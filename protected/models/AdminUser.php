<?php
/**
 * AdminUser model representing the admin_users table.
 * 
 * This model handles admin user data and authentication-related operations.
 * 
 * @property int $id
 * @property string $username
 * @property string $password_hash
 * @property string $email
 * @property int $status
 * @property string $last_login_at
 * @property string $created_at
 * @property string $updated_at
 * 
 * @package application.models
 */
class AdminUser extends CActiveRecord
{
    /**
     * Status constants
     */
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;

    /**
     * @var string Virtual attribute for password input (not stored directly)
     */
    public $password;

    /**
     * @var string Virtual attribute for password confirmation
     */
    public $password_confirm;

    /**
     * Returns the static model of the specified AR class.
     * 
     * @param string $className Active record class name
     * @return AdminUser The static model class
     */
    public static function model($className = __CLASS__)
    {
        return parent::model($className);
    }

    /**
     * Returns the database table name.
     * 
     * @return string The table name
     */
    public function tableName()
    {
        return 'admin_users';
    }

    /**
     * Returns the validation rules for attributes.
     * 
     * @return array Validation rules
     */
    public function rules()
    {
        return array(
            // Required fields for create
            array('username, email', 'required'),
            array('password', 'required', 'on' => 'create'),
            
            // Password confirmation
            array('password_confirm', 'compare', 'compareAttribute' => 'password', 
                'message' => Yii::t('admin', 'Passwords do not match.')),
            
            // Length constraints
            array('username', 'length', 'max' => 50),
            array('email', 'length', 'max' => 100),
            array('password, password_confirm', 'length', 'min' => 6, 'max' => 255),
            
            // Format validation
            array('email', 'email'),
            array('username', 'match', 'pattern' => '/^[a-zA-Z0-9_]+$/',
                'message' => Yii::t('admin', 'Username can only contain letters, numbers, and underscores.')),
            
            // Unique constraints
            array('username', 'unique', 'caseSensitive' => false,
                'message' => Yii::t('admin', 'This username is already taken.')),
            array('email', 'unique', 'caseSensitive' => false,
                'message' => Yii::t('admin', 'This email is already registered.')),
            
            // Status validation
            array('status', 'numerical', 'integerOnly' => true),
            array('status', 'in', 'range' => array(self::STATUS_INACTIVE, self::STATUS_ACTIVE)),
            
            // Search scenario
            array('id, username, email, status, created_at', 'safe', 'on' => 'search'),
        );
    }

    /**
     * Returns the attribute labels.
     * 
     * @return array Attribute labels
     */
    public function attributeLabels()
    {
        return array(
            'id' => 'ID',
            'username' => Yii::t('admin', 'Username'),
            'password' => Yii::t('admin', 'Password'),
            'password_confirm' => Yii::t('admin', 'Confirm Password'),
            'password_hash' => Yii::t('admin', 'Password Hash'),
            'email' => Yii::t('admin', 'Email'),
            'status' => Yii::t('admin', 'Status'),
            'last_login_at' => Yii::t('admin', 'Last Login'),
            'created_at' => Yii::t('admin', 'Created At'),
            'updated_at' => Yii::t('admin', 'Updated At'),
        );
    }

    /**
     * Executes before saving the model.
     * 
     * @return bool Whether to proceed with saving
     */
    protected function beforeSave()
    {
        if (parent::beforeSave()) {
            // Set timestamps
            if ($this->isNewRecord) {
                $this->created_at = date('Y-m-d H:i:s');
            }
            $this->updated_at = date('Y-m-d H:i:s');

            // Hash password if set
            if (!empty($this->password)) {
                $this->password_hash = $this->hashPassword($this->password);
            }

            return true;
        }
        return false;
    }

    /**
     * Hashes a password using PHP's password_hash function.
     * 
     * @param string $password The plain text password
     * @return string The hashed password
     */
    public function hashPassword($password)
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    /**
     * Validates a password against the stored hash.
     * 
     * @param string $password The plain text password to validate
     * @return bool Whether the password is valid
     */
    public function validatePassword($password)
    {
        return password_verify($password, $this->password_hash);
    }

    /**
     * Updates the last login timestamp.
     * 
     * @return bool Whether the update was successful
     */
    public function updateLastLogin()
    {
        return $this->updateByPk($this->id, array(
            'last_login_at' => date('Y-m-d H:i:s'),
        ));
    }

    /**
     * Returns the status options for dropdowns.
     * 
     * @return array Status options
     */
    public static function getStatusOptions()
    {
        return array(
            self::STATUS_ACTIVE => Yii::t('admin', 'Active'),
            self::STATUS_INACTIVE => Yii::t('admin', 'Inactive'),
        );
    }

    /**
     * Returns the status label for this model.
     * 
     * @return string The status label
     */
    public function getStatusLabel()
    {
        $options = self::getStatusOptions();
        return isset($options[$this->status]) ? $options[$this->status] : Yii::t('admin', 'Unknown');
    }

    /**
     * Retrieves a list of models based on the current search/filter conditions.
     * 
     * @return CActiveDataProvider The data provider for searching
     */
    public function search()
    {
        $criteria = new CDbCriteria;

        $criteria->compare('id', $this->id);
        $criteria->compare('username', $this->username, true);
        $criteria->compare('email', $this->email, true);
        $criteria->compare('status', $this->status);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
            'sort' => array(
                'defaultOrder' => 'created_at DESC',
            ),
            'pagination' => array(
                'pageSize' => Yii::app()->params['defaultPageSize'],
            ),
        ));
    }
}

