<?php
/**
 * Stock model representing the stocks table.
 * 
 * This model handles stock/inventory data with full CRUD operations.
 * 
 * @property int $id
 * @property string $name
 * @property string $description
 * @property int $quantity
 * @property float $price
 * @property int $status
 * @property string $created_at
 * @property string $updated_at
 * 
 * @package application.models
 */
class Stock extends CActiveRecord
{
    /**
     * Status constants
     */
    const STATUS_DELETED = 0;
    const STATUS_ACTIVE = 1;

    /**
     * Returns the static model of the specified AR class.
     * 
     * @param string $className Active record class name
     * @return Stock The static model class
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
        return 'stocks';
    }

    /**
     * Default scope to exclude soft-deleted records.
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
     * Returns the validation rules for attributes.
     * 
     * @return array Validation rules
     */
    public function rules()
    {
        return array(
            // Required fields
            array('name, quantity, price', 'required'),
            
            // Length constraints
            array('name', 'length', 'max' => 100),
            array('description', 'length', 'max' => 1000),
            
            // Numerical validation
            array('quantity', 'numerical', 'integerOnly' => true, 'min' => 0,
                'message' => Yii::t('admin', 'Quantity must be a positive number.')),
            array('price', 'numerical', 'min' => 0,
                'message' => Yii::t('admin', 'Price must be a positive number.')),
            
            // Status validation
            array('status', 'numerical', 'integerOnly' => true),
            array('status', 'in', 'range' => array(self::STATUS_DELETED, self::STATUS_ACTIVE)),
            
            // Search scenario
            array('id, name, description, quantity, price, status, created_at', 'safe', 'on' => 'search'),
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
            'name' => Yii::t('admin', 'Stock Name'),
            'description' => Yii::t('admin', 'Description'),
            'quantity' => Yii::t('admin', 'Quantity'),
            'price' => Yii::t('admin', 'Price'),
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
            if ($this->description) {
                $this->description = trim($this->description);
            }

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
     * Returns stock level badge based on quantity.
     * 
     * @return string HTML badge
     */
    public function getStockLevelBadge()
    {
        if ($this->quantity <= 0) {
            return '<span class="badge bg-danger">' . Yii::t('admin', 'Out of Stock') . '</span>';
        } elseif ($this->quantity <= 10) {
            return '<span class="badge bg-warning">' . Yii::t('admin', 'Low Stock') . '</span>';
        } else {
            return '<span class="badge bg-success">' . Yii::t('admin', 'In Stock') . '</span>';
        }
    }

    /**
     * Returns formatted price with currency symbol.
     * 
     * @return string Formatted price
     */
    public function getFormattedPrice()
    {
        return '$' . number_format($this->price, 2);
    }

    /**
     * Returns the total value (quantity * price).
     * 
     * @return float Total value
     */
    public function getTotalValue()
    {
        return $this->quantity * $this->price;
    }

    /**
     * Returns formatted total value.
     * 
     * @return string Formatted total value
     */
    public function getFormattedTotalValue()
    {
        return '$' . number_format($this->getTotalValue(), 2);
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
        $criteria->compare('description', $this->description, true);
        $criteria->compare('quantity', $this->quantity);
        $criteria->compare('price', $this->price);
        
        // Only show active records by default
        $criteria->compare('status', self::STATUS_ACTIVE);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
            'sort' => array(
                'defaultOrder' => 'created_at DESC',
                'attributes' => array(
                    'id',
                    'name',
                    'quantity',
                    'price',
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
            'description' => $this->description,
            'quantity' => $this->quantity,
            'price' => $this->price,
            'total_value' => $this->getTotalValue(),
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
            'name' => 'Stock Name',
            'description' => 'Description',
            'quantity' => 'Quantity',
            'price' => 'Price',
            'total_value' => 'Total Value',
            'created_at' => 'Created At',
        );
    }

    /**
     * Get total inventory value across all stocks.
     * 
     * @return float Total inventory value
     */
    public static function getTotalInventoryValue()
    {
        $sql = "SELECT SUM(quantity * price) as total FROM stocks WHERE status = :status";
        $result = Yii::app()->db->createCommand($sql)
            ->bindValue(':status', self::STATUS_ACTIVE)
            ->queryScalar();
        return $result ? $result : 0;
    }

    /**
     * Get count of low stock items (quantity <= 10).
     * 
     * @return int Count of low stock items
     */
    public static function getLowStockCount()
    {
        return self::model()->count('quantity <= 10 AND status = :status', array(
            ':status' => self::STATUS_ACTIVE,
        ));
    }

    /**
     * Get count of out of stock items (quantity = 0).
     * 
     * @return int Count of out of stock items
     */
    public static function getOutOfStockCount()
    {
        return self::model()->count('quantity = 0 AND status = :status', array(
            ':status' => self::STATUS_ACTIVE,
        ));
    }
}

