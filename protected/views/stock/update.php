<?php
/**
 * Stock Update View
 * 
 * Displays the form for updating an existing stock item.
 * 
 * @var StockController $this The controller instance
 * @var Stock $model The stock model
 */
?>

<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-edit mr-2"></i>
                    <?php echo Yii::t('admin', 'Update Stock: {name}', array('{name}' => CHtml::encode($model->name))); ?>
                </h3>
            </div>
            
            <?php $this->renderPartial('_form', array('model' => $model)); ?>
        </div>
    </div>
</div>

