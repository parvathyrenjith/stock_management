<?php
/**
 * Customer Form Partial View
 * 
 * Reusable form for creating and updating customers.
 * Supports both server-side and client-side validation.
 * 
 * @var CustomerController $this The controller instance
 * @var Customer $model The customer model
 * @var CActiveForm $form The form widget (passed from parent)
 */
?>

<?php $form = $this->beginWidget('CActiveForm', array(
    'id' => 'customer-form',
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
            <?php echo $form->textField($model, 'name', array(
                'class' => 'form-control',
                'maxlength' => 100,
                'placeholder' => Yii::t('admin', 'Enter customer name'),
            )); ?>
            <?php echo $form->error($model, 'name', array('class' => 'help-block')); ?>
        </div>
    </div>
    
    <!-- Email Field -->
    <div class="form-group row <?php echo $model->hasErrors('email') ? 'has-error' : ''; ?>">
        <?php echo $form->labelEx($model, 'email', array(
            'class' => 'col-sm-3 col-form-label',
        )); ?>
        <div class="col-sm-9">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                </div>
                <?php echo $form->emailField($model, 'email', array(
                    'class' => 'form-control',
                    'maxlength' => 100,
                    'placeholder' => Yii::t('admin', 'Enter email address'),
                )); ?>
            </div>
            <?php echo $form->error($model, 'email', array('class' => 'help-block')); ?>
        </div>
    </div>
    
    <!-- Phone Field -->
    <div class="form-group row <?php echo $model->hasErrors('phone') ? 'has-error' : ''; ?>">
        <?php echo $form->labelEx($model, 'phone', array(
            'class' => 'col-sm-3 col-form-label',
        )); ?>
        <div class="col-sm-9">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                </div>
                <?php echo $form->textField($model, 'phone', array(
                    'class' => 'form-control',
                    'maxlength' => 20,
                    'placeholder' => Yii::t('admin', 'Enter phone number'),
                )); ?>
            </div>
            <?php echo $form->error($model, 'phone', array('class' => 'help-block')); ?>
            <small class="form-text text-muted">
                <?php echo Yii::t('admin', 'Format: +1-555-0123 or (555) 012-3456'); ?>
            </small>
        </div>
    </div>
</div>

<div class="card-footer">
    <div class="row">
        <div class="col-sm-9 offset-sm-3">
            <?php echo CHtml::submitButton($model->isNewRecord ? Yii::t('admin', 'Create Customer') : Yii::t('admin', 'Update Customer'), array(
                'class' => 'btn btn-primary',
            )); ?>
            
            <a href="<?php echo $this->createUrl('index'); ?>" class="btn btn-secondary">
                <?php echo Yii::t('admin', 'Cancel'); ?>
            </a>
        </div>
    </div>
</div>

<?php $this->endWidget(); ?>

<?php
// Register client-side validation CSS
Yii::app()->clientScript->registerCss('form-validation', '
    .has-error .form-control {
        border-color: #dc3545;
    }
    .has-error .form-control:focus {
        border-color: #dc3545;
        box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
    }
    .has-error .input-group-text {
        border-color: #dc3545;
        color: #dc3545;
    }
    .help-block {
        display: block;
        margin-top: 5px;
        margin-bottom: 0;
        color: #dc3545;
        font-size: 0.875rem;
    }
');
?>

