<?php
/**
 * Stock Create View
 * 
 * Displays the form for creating a new stock item.
 * 
 * @var StockController $this The controller instance
 * @var Stock $model The stock model
 */
?>

<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-plus-circle mr-2"></i>
                    <?php echo Yii::t('admin', 'Add New Stock Item'); ?>
                </h3>
            </div>
            
            <?php $this->renderPartial('_form', array('model' => $model)); ?>
        </div>
    </div>
</div>

