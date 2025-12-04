<?php
/**
 * LoginForm is the model for the admin login form.
 * 
 * Handles validation and authentication for admin login.
 * 
 * @package application.components
 */
class LoginForm extends CFormModel
{
    /**
     * @var string The username
     */
    public $username;

    /**
     * @var string The password
     */
    public $password;

    /**
     * @var bool Whether to remember the login
     */
    public $rememberMe = false;

    /**
     * @var AdminIdentity|null The identity object after authentication
     */
    private $_identity;

    /**
     * Declares the validation rules.
     * 
     * @return array Validation rules
     */
    public function rules()
    {
        return array(
            // Username and password are required
            array('username, password', 'required'),
            // Username length validation
            array('username', 'length', 'max' => 50),
            // Password length validation
            array('password', 'length', 'max' => 255),
            // rememberMe needs to be a boolean
            array('rememberMe', 'boolean'),
            // Password needs to be authenticated
            array('password', 'authenticate'),
        );
    }

    /**
     * Declares attribute labels.
     * 
     * @return array Attribute labels
     */
    public function attributeLabels()
    {
        return array(
            'username' => Yii::t('admin', 'Username'),
            'password' => Yii::t('admin', 'Password'),
            'rememberMe' => Yii::t('admin', 'Remember me'),
        );
    }

    /**
     * Authenticates the password.
     * This is the 'authenticate' validator as declared in rules().
     * 
     * @param string $attribute The attribute to validate
     * @param array $params Validation parameters
     */
    public function authenticate($attribute, $params)
    {
        // Only validate if there are no other errors
        if (!$this->hasErrors()) {
            $this->_identity = new AdminIdentity($this->username, $this->password);
            
            if (!$this->_identity->authenticate()) {
                $this->addError('password', $this->_identity->getErrorMessage());
            }
        }
    }

    /**
     * Logs in the user using the given username and password.
     * 
     * @return bool Whether login is successful
     */
    public function login()
    {
        if ($this->_identity === null) {
            $this->_identity = new AdminIdentity($this->username, $this->password);
            $this->_identity->authenticate();
        }

        if ($this->_identity->errorCode === AdminIdentity::ERROR_NONE) {
            // Set session duration based on remember me
            $duration = $this->rememberMe ? 3600 * 24 * 30 : 0; // 30 days or session
            Yii::app()->user->login($this->_identity, $duration);
            return true;
        }

        return false;
    }

    /**
     * Gets the error message from the last authentication attempt.
     * 
     * @return string The error message
     */
    public function getAuthError()
    {
        if ($this->_identity !== null) {
            return $this->_identity->getErrorMessage();
        }
        return '';
    }
}

