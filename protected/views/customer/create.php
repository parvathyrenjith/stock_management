<?php
/**
 * Customer Create View
 * 
 * Displays the form for creating a new customer.
 * 
 * @var CustomerController $this The controller instance
 * @var Customer $model The customer model
 */
?>

<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-user-plus mr-2"></i>
                    <?php echo Yii::t('admin', 'Create New Customer'); ?>
                </h3>
            </div>
            
            <?php $this->renderPartial('_form', array('model' => $model)); ?>
        </div>
    </div>
</div>

