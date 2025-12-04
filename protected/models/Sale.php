<?php
/**
 * Sale model representing the sales table.
 * 
 * @property int $id
 * @property int $customer_id
 * @property float $total_amount
 * @property int $status
 * @property string $notes
 * @property string $created_at
 * @property string $updated_at
 * 
 * @property Customer $customer
 * @property SaleItem[] $items
 * 
 * @package application.models
 */
class Sale extends CActiveRecord
{
    /**
     * Status constants
     */
    const STATUS_CANCELLED = 0;
    const STATUS_COMPLETED = 1;
    const STATUS_PENDING = 2;

    /**
     * Returns the static model of the specified AR class.
     */
    public static function model($className = __CLASS__)
    {
        return parent::model($className);
    }

    /**
     * Returns the database table name.
     */
    public function tableName()
    {
        return 'sales';
    }

    /**
     * Returns the validation rules for attributes.
     */
    public function rules()
    {
        return array(
            array('customer_id', 'required'),
            array('customer_id', 'numerical', 'integerOnly' => true),
            array('total_amount', 'numerical'),
            array('status', 'in', 'range' => array(self::STATUS_CANCELLED, self::STATUS_COMPLETED, self::STATUS_PENDING)),
            array('notes', 'safe'),
            array('id, customer_id, total_amount, status, created_at', 'safe', 'on' => 'search'),
        );
    }

    /**
     * Returns the relational rules.
     */
    public function relations()
    {
        return array(
            'customer' => array(self::BELONGS_TO, 'Customer', 'customer_id'),
            'items' => array(self::HAS_MANY, 'SaleItem', 'sale_id'),
        );
    }

    /**
     * Returns the attribute labels.
     */
    public function attributeLabels()
    {
        return array(
            'id' => 'Sale ID',
            'customer_id' => Yii::t('admin', 'Customer'),
            'total_amount' => Yii::t('admin', 'Total Amount'),
            'status' => Yii::t('admin', 'Status'),
            'notes' => Yii::t('admin', 'Notes'),
            'created_at' => Yii::t('admin', 'Created At'),
            'updated_at' => Yii::t('admin', 'Updated At'),
        );
    }

    /**
     * Before save callback.
     */
    protected function beforeSave()
    {
        if (parent::beforeSave()) {
            if ($this->isNewRecord) {
                $this->created_at = date('Y-m-d H:i:s');
                $this->status = self::STATUS_COMPLETED;
            }
            $this->updated_at = date('Y-m-d H:i:s');
            return true;
        }
        return false;
    }

    /**
     * Returns the status options.
     */
    public static function getStatusOptions()
    {
        return array(
            self::STATUS_COMPLETED => Yii::t('admin', 'Completed'),
            self::STATUS_PENDING => Yii::t('admin', 'Pending'),
            self::STATUS_CANCELLED => Yii::t('admin', 'Cancelled'),
        );
    }

    /**
     * Returns the status label.
     */
    public function getStatusLabel()
    {
        $options = self::getStatusOptions();
        return isset($options[$this->status]) ? $options[$this->status] : 'Unknown';
    }

    /**
     * Returns the status badge HTML.
     */
    public function getStatusBadge()
    {
        $badges = array(
            self::STATUS_COMPLETED => '<span class="badge bg-success">Completed</span>',
            self::STATUS_PENDING => '<span class="badge bg-warning">Pending</span>',
            self::STATUS_CANCELLED => '<span class="badge bg-danger">Cancelled</span>',
        );
        return isset($badges[$this->status]) ? $badges[$this->status] : '';
    }

    /**
     * Returns formatted total amount.
     */
    public function getFormattedTotal()
    {
        return '$' . number_format($this->total_amount, 2);
    }

    /**
     * Calculate and update total amount from items.
     */
    public function calculateTotal()
    {
        $total = 0;
        foreach ($this->items as $item) {
            $total += $item->total_price;
        }
        $this->total_amount = $total;
        return $total;
    }

    /**
     * Search method for CGridView.
     */
    public function search()
    {
        $criteria = new CDbCriteria;
        $criteria->with = array('customer');

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.customer_id', $this->customer_id);
        $criteria->compare('t.status', $this->status);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
            'sort' => array(
                'defaultOrder' => 't.created_at DESC',
            ),
            'pagination' => array(
                'pageSize' => Yii::app()->params['defaultPageSize'],
            ),
        ));
    }

    /**
     * Get total sales amount.
     */
    public static function getTotalSalesAmount()
    {
        $result = Yii::app()->db->createCommand()
            ->select('SUM(total_amount) as total')
            ->from('sales')
            ->where('status = :status', array(':status' => self::STATUS_COMPLETED))
            ->queryScalar();
        return $result ? $result : 0;
    }

    /**
     * Get today's sales count.
     */
    public static function getTodaySalesCount()
    {
        return self::model()->count(
            'DATE(created_at) = CURDATE() AND status = :status',
            array(':status' => self::STATUS_COMPLETED)
        );
    }
}

