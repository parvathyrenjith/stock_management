<?php
/**
 * AdminIdentity class for admin user authentication.
 * 
 * Implements Yii's IUserIdentity interface to authenticate admin users
 * against the admin_users table using secure password verification.
 * 
 * @package application.components
 */
class AdminIdentity extends CUserIdentity
{
    /**
     * @var int|null The admin user ID after successful authentication
     */
    private $_id;

    /**
     * @var string|null The admin email after successful authentication
     */
    private $_email;

    /**
     * Error codes for authentication failures
     */
    const ERROR_ACCOUNT_INACTIVE = 10;
    const ERROR_ACCOUNT_LOCKED = 11;

    /**
     * Authenticates an admin user.
     * 
     * Validates username/password against the database using secure
     * password_verify() function. Logs login attempts for security.
     * 
     * @return bool Whether authentication succeeded
     */
    public function authenticate()
    {
        $record = AdminUser::model()->findByAttributes(array(
            'username' => $this->username
        ));

        if ($record === null) {
            $this->errorCode = self::ERROR_USERNAME_INVALID;
            $this->logLoginAttempt(false);
        } elseif (!$record->validatePassword($this->password)) {
            $this->errorCode = self::ERROR_PASSWORD_INVALID;
            $this->logLoginAttempt(false);
        } elseif ($record->status != AdminUser::STATUS_ACTIVE) {
            $this->errorCode = self::ERROR_ACCOUNT_INACTIVE;
            $this->logLoginAttempt(false);
        } else {
            // Check for account lockout due to too many failed attempts
            if ($this->isAccountLocked()) {
                $this->errorCode = self::ERROR_ACCOUNT_LOCKED;
                return false;
            }

            $this->_id = $record->id;
            $this->_email = $record->email;
            $this->errorCode = self::ERROR_NONE;

            // Set persistent state data
            $this->setState('username', $record->username);
            $this->setState('email', $record->email);
            $this->setState('lastLogin', $record->last_login_at);

            // Update last login time
            $record->updateLastLogin();

            // Log successful attempt
            $this->logLoginAttempt(true);
        }

        return !$this->errorCode;
    }

    /**
     * Returns the unique identifier for the admin user.
     * 
     * @return int|null The admin user ID
     */
    public function getId()
    {
        return $this->_id;
    }

    /**
     * Returns the admin user's email.
     * 
     * @return string|null The admin email
     */
    public function getEmail()
    {
        return $this->_email;
    }

    /**
     * Gets the error message based on the error code.
     * 
     * @return string Human-readable error message
     */
    public function getErrorMessage()
    {
        $messages = array(
            self::ERROR_NONE => '',
            self::ERROR_USERNAME_INVALID => Yii::t('admin', 'Invalid username.'),
            self::ERROR_PASSWORD_INVALID => Yii::t('admin', 'Invalid password.'),
            self::ERROR_ACCOUNT_INACTIVE => Yii::t('admin', 'Your account is inactive.'),
            self::ERROR_ACCOUNT_LOCKED => Yii::t('admin', 'Account is temporarily locked due to too many failed attempts.'),
            self::ERROR_UNKNOWN_IDENTITY => Yii::t('admin', 'Unknown error occurred.'),
        );

        return isset($messages[$this->errorCode]) 
            ? $messages[$this->errorCode] 
            : $messages[self::ERROR_UNKNOWN_IDENTITY];
    }

    /**
     * Logs a login attempt for rate limiting and security auditing.
     * 
     * @param bool $successful Whether the login attempt was successful
     */
    protected function logLoginAttempt($successful)
    {
        try {
            $command = Yii::app()->db->createCommand();
            $command->insert('admin_login_attempts', array(
                'ip_address' => Yii::app()->request->getUserHostAddress(),
                'username' => $this->username,
                'attempted_at' => date('Y-m-d H:i:s'),
                'successful' => $successful ? 1 : 0,
            ));
        } catch (Exception $e) {
            Yii::log('Failed to log login attempt: ' . $e->getMessage(), CLogger::LEVEL_ERROR);
        }
    }

    /**
     * Checks if the account should be locked due to too many failed attempts.
     * 
     * @return bool Whether the account is locked
     */
    protected function isAccountLocked()
    {
        $params = Yii::app()->params['loginThrottle'];
        $maxAttempts = isset($params['maxAttempts']) ? $params['maxAttempts'] : 5;
        $lockoutTime = isset($params['lockoutTime']) ? $params['lockoutTime'] : 900;

        $ip = Yii::app()->request->getUserHostAddress();
        $since = date('Y-m-d H:i:s', time() - $lockoutTime);

        try {
            $count = Yii::app()->db->createCommand()
                ->select('COUNT(*)')
                ->from('admin_login_attempts')
                ->where('ip_address = :ip AND attempted_at > :since AND successful = 0', array(
                    ':ip' => $ip,
                    ':since' => $since,
                ))
                ->queryScalar();

            return $count >= $maxAttempts;
        } catch (Exception $e) {
            Yii::log('Failed to check login attempts: ' . $e->getMessage(), CLogger::LEVEL_ERROR);
            return false;
        }
    }
}

