<?php
/**
 * SaleItem model representing the sale_items table.
 * 
 * @property int $id
 * @property int $sale_id
 * @property int $stock_id
 * @property int $quantity
 * @property float $unit_price
 * @property float $total_price
 * @property string $created_at
 * 
 * @property Sale $sale
 * @property Stock $stock
 * 
 * @package application.models
 */
class SaleItem extends CActiveRecord
{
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
        return 'sale_items';
    }

    /**
     * Returns the validation rules for attributes.
     */
    public function rules()
    {
        return array(
            array('sale_id, stock_id, quantity, unit_price', 'required'),
            array('sale_id, stock_id, quantity', 'numerical', 'integerOnly' => true),
            array('quantity', 'numerical', 'min' => 1),
            array('unit_price, total_price', 'numerical'),
        );
    }

    /**
     * Returns the relational rules.
     */
    public function relations()
    {
        return array(
            'sale' => array(self::BELONGS_TO, 'Sale', 'sale_id'),
            'stock' => array(self::BELONGS_TO, 'Stock', 'stock_id'),
        );
    }

    /**
     * Returns the attribute labels.
     */
    public function attributeLabels()
    {
        return array(
            'id' => 'ID',
            'sale_id' => Yii::t('admin', 'Sale'),
            'stock_id' => Yii::t('admin', 'Product'),
            'quantity' => Yii::t('admin', 'Quantity'),
            'unit_price' => Yii::t('admin', 'Unit Price'),
            'total_price' => Yii::t('admin', 'Total Price'),
            'created_at' => Yii::t('admin', 'Created At'),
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
            }
            // Calculate total price
            $this->total_price = $this->quantity * $this->unit_price;
            return true;
        }
        return false;
    }

    /**
     * After save - update stock quantity.
     */
    protected function afterSave()
    {
        parent::afterSave();
        
        // Reduce stock quantity after sale
        if ($this->isNewRecord) {
            $stock = Stock::model()->findByPk($this->stock_id);
            if ($stock) {
                $stock->quantity = max(0, $stock->quantity - $this->quantity);
                $stock->save(false, array('quantity', 'updated_at'));
            }
        }
    }

    /**
     * Returns formatted unit price.
     */
    public function getFormattedUnitPrice()
    {
        return '$' . number_format($this->unit_price, 2);
    }

    /**
     * Returns formatted total price.
     */
    public function getFormattedTotalPrice()
    {
        return '$' . number_format($this->total_price, 2);
    }
}

