<?php
/**
 * Customer model representing the customers table.
 * 
 * This model handles customer data with full CRUD operations.
 * Designed to support both hard and soft delete operations.
 * 
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $phone
 * @property int $status
 * @property string $created_at
 * @property string $updated_at
 * 
 * @package application.models
 */
class Customer extends CActiveRecord
{
    /**
     * Status constants (for soft delete capability)
     */
    const STATUS_DELETED = 0;
    const STATUS_ACTIVE = 1;

    /**
     * Returns the static model of the specified AR class.
     * 
     * @param string $className Active record class name
     * @return Customer The static model class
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
        return 'customers';
    }

    /**
     * Default scope to exclude soft-deleted records.
     * Comment out for hard delete only implementation.
     * 
     * @return array Default scope criteria
     */
    public function defaultScope()
    {
        return array(
            'condition' => $this->getTableAlias(false, false) . '.status = :status',
            'params' => array(':status' => self::STATUS_ACTIVE),
        );
    }

    /**
     * Named scope to include all records (including deleted).
     * 
     * @return Customer This model instance
     */
    public function withDeleted()
    {
        $this->getDbCriteria()->mergeWith(array(
            'condition' => '',
            'params' => array(),
        ));
        return $this;
    }

    /**
     * Named scope to get only deleted records.
     * 
     * @return Customer This model instance
     */
    public function onlyDeleted()
    {
        $this->getDbCriteria()->mergeWith(array(
            'condition' => $this->getTableAlias(false, false) . '.status = :status',
            'params' => array(':status' => self::STATUS_DELETED),
        ));
        return $this;
    }

    /**
     * Returns the validation rules for attributes.
     * 
     * @return array Validation rules
     */
    public function rules()
    {
        return array(
            // Required fields
            array('name, email, phone', 'required'),
            
            // Length constraints
            array('name', 'length', 'max' => 100),
            array('email', 'length', 'max' => 100),
            array('phone', 'length', 'max' => 20),
            
            // Email format validation
            array('email', 'email', 
                'message' => Yii::t('admin', 'Please enter a valid email address.')),
            
            // Unique email constraint
            array('email', 'unique', 'caseSensitive' => false,
                'criteria' => array(
                    'condition' => 'status = :status',
                    'params' => array(':status' => self::STATUS_ACTIVE),
                ),
                'message' => Yii::t('admin', 'This email is already registered.')),
            
            // Phone format validation (optional, adjust pattern as needed)
            array('phone', 'match', 'pattern' => '/^[\d\s\+\-\(\)]+$/',
                'message' => Yii::t('admin', 'Please enter a valid phone number.')),
            
            // Status validation
            array('status', 'numerical', 'integerOnly' => true),
            array('status', 'in', 'range' => array(self::STATUS_DELETED, self::STATUS_ACTIVE)),
            
            // Search scenario
            array('id, name, email, phone, status, created_at', 'safe', 'on' => 'search'),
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
            'name' => Yii::t('admin', 'Name'),
            'email' => Yii::t('admin', 'Email'),
            'phone' => Yii::t('admin', 'Phone'),
            'status' => Yii::t('admin', 'Status'),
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
                $this->status = self::STATUS_ACTIVE;
            }
            $this->updated_at = date('Y-m-d H:i:s');

            // Trim and sanitize inputs
            $this->name = trim($this->name);
            $this->email = strtolower(trim($this->email));
            $this->phone = trim($this->phone);

            return true;
        }
        return false;
    }

    /**
     * Performs a soft delete by setting status to deleted.
     * 
     * @return bool Whether the soft delete was successful
     */
    public function softDelete()
    {
        $this->status = self::STATUS_DELETED;
        $this->updated_at = date('Y-m-d H:i:s');
        return $this->save(false, array('status', 'updated_at'));
    }

    /**
     * Restores a soft-deleted record.
     * 
     * @return bool Whether the restore was successful
     */
    public function restore()
    {
        $this->status = self::STATUS_ACTIVE;
        $this->updated_at = date('Y-m-d H:i:s');
        return $this->save(false, array('status', 'updated_at'));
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
            self::STATUS_DELETED => Yii::t('admin', 'Deleted'),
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
     * Returns the status badge HTML for display.
     * 
     * @return string HTML badge
     */
    public function getStatusBadge()
    {
        $badges = array(
            self::STATUS_ACTIVE => '<span class="badge bg-success">' . Yii::t('admin', 'Active') . '</span>',
            self::STATUS_DELETED => '<span class="badge bg-danger">' . Yii::t('admin', 'Deleted') . '</span>',
        );
        return isset($badges[$this->status]) ? $badges[$this->status] : '';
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
        $criteria->compare('name', $this->name, true);
        $criteria->compare('email', $this->email, true);
        $criteria->compare('phone', $this->phone, true);
        
        // Only show active records by default
        $criteria->compare('status', self::STATUS_ACTIVE);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
            'sort' => array(
                'defaultOrder' => 'created_at DESC',
                'attributes' => array(
                    'id',
                    'name',
                    'email',
                    'phone',
                    'created_at',
                ),
            ),
            'pagination' => array(
                'pageSize' => Yii::app()->params['defaultPageSize'],
            ),
        ));
    }

    /**
     * Returns data formatted for CSV export.
     * 
     * @return array The export data
     */
    public function getExportData()
    {
        return array(
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'created_at' => $this->created_at,
        );
    }

    /**
     * Returns column definitions for CSV export.
     * 
     * @return array Column definitions
     */
    public static function getExportColumns()
    {
        return array(
            'id' => 'ID',
            'name' => 'Name',
            'email' => 'Email',
            'phone' => 'Phone',
            'created_at' => 'Created At',
        );
    }
}

