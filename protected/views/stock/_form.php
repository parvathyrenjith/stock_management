<?php
/**
 * Stock Form Partial View
 * 
 * Reusable form for creating and updating stock items.
 * 
 * @var StockController $this The controller instance
 * @var Stock $model The stock model
 */
?>

<?php $form = $this->beginWidget('CActiveForm', array(
    'id' => 'stock-form',
    'enableAjaxValidation' => true,
    'enableClientValidation' => true,
    'clientOptions' => array(
        'validateOnSubmit' => true,
        'validateOnChange' => true,
    ),
    'htmlOptions' => array(
        'class' => 'form-horizontal',
    ),
)); ?>

<div class="card-body">
    <p class="text-muted">
        <span class="text-danger">*</span> <?php echo Yii::t('admin', 'indicates required fields'); ?>
    </p>
    
    <!-- Name Field -->
    <div class="form-group row <?php echo $model->hasErrors('name') ? 'has-error' : ''; ?>">
        <?php echo $form->labelEx($model, 'name', array(
            'class' => 'col-sm-3 col-form-label',
        )); ?>
        <div class="col-sm-9">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-box"></i></span>
                </div>
                <?php echo $form->textField($model, 'name', array(
                    'class' => 'form-control',
                    'maxlength' => 100,
                    'placeholder' => Yii::t('admin', 'Enter stock name (e.g., Toothpaste, Shampoo)'),
                )); ?>
            </div>
            <?php echo $form->error($model, 'name', array('class' => 'help-block')); ?>
        </div>
    </div>
    
    <!-- Description Field -->
    <div class="form-group row <?php echo $model->hasErrors('description') ? 'has-error' : ''; ?>">
        <?php echo $form->labelEx($model, 'description', array(
            'class' => 'col-sm-3 col-form-label',
        )); ?>
        <div class="col-sm-9">
            <?php echo $form->textArea($model, 'description', array(
                'class' => 'form-control',
                'rows' => 3,
                'maxlength' => 1000,
                'placeholder' => Yii::t('admin', 'Enter description (optional)'),
            )); ?>
            <?php echo $form->error($model, 'description', array('class' => 'help-block')); ?>
        </div>
    </div>
    
    <!-- Quantity Field -->
    <div class="form-group row <?php echo $model->hasErrors('quantity') ? 'has-error' : ''; ?>">
        <?php echo $form->labelEx($model, 'quantity', array(
            'class' => 'col-sm-3 col-form-label',
        )); ?>
        <div class="col-sm-9">
            <div class="input-group" style="max-width: 200px;">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-cubes"></i></span>
                </div>
                <?php echo $form->numberField($model, 'quantity', array(
                    'class' => 'form-control',
                    'min' => 0,
                    'placeholder' => '0',
                )); ?>
            </div>
            <?php echo $form->error($model, 'quantity', array('class' => 'help-block')); ?>
            <small class="form-text text-muted">
                <?php echo Yii::t('admin', 'Number of items in stock'); ?>
            </small>
        </div>
    </div>
    
    <!-- Price Field -->
    <div class="form-group row <?php echo $model->hasErrors('price') ? 'has-error' : ''; ?>">
        <?php echo $form->labelEx($model, 'price', array(
            'class' => 'col-sm-3 col-form-label',
        )); ?>
        <div class="col-sm-9">
            <div class="input-group" style="max-width: 200px;">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                </div>
                <?php echo $form->textField($model, 'price', array(
                    'class' => 'form-control',
                    'placeholder' => '0.00',
                )); ?>
            </div>
            <?php echo $form->error($model, 'price', array('class' => 'help-block')); ?>
            <small class="form-text text-muted">
                <?php echo Yii::t('admin', 'Price per unit'); ?>
            </small>
        </div>
    </div>
</div>

<div class="card-footer">
    <div class="row">
        <div class="col-sm-9 offset-sm-3">
            <?php echo CHtml::submitButton($model->isNewRecord ? Yii::t('admin', 'Add Stock') : Yii::t('admin', 'Update Stock'), array(
                'class' => 'btn btn-primary',
            )); ?>
            
            <a href="<?php echo $this->createUrl('index'); ?>" class="btn btn-secondary">
                <?php echo Yii::t('admin', 'Cancel'); ?>
            </a>
        </div>
    </div>
</div>

<?php $this->endWidget(); ?>

