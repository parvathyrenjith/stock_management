<?php
/**
 * Customer Update View
 * 
 * Displays the form for updating an existing customer.
 * 
 * @var CustomerController $this The controller instance
 * @var Customer $model The customer model
 */
?>

<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-user-edit mr-2"></i>
                    <?php echo Yii::t('admin', 'Update Customer: {name}', array('{name}' => CHtml::encode($model->name))); ?>
                </h3>
            </div>
            
            <?php $this->renderPartial('_form', array('model' => $model)); ?>
        </div>
    </div>
</div>

