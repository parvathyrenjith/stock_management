<?php
/**
 * Admin Login View
 * 
 * Displays the admin login form.
 * 
 * @var SiteController $this The controller instance
 * @var LoginForm $model The login form model
 */
?>

<div class="card login-card-body">
    <div class="card-body">
        <p class="login-box-msg"><?php echo Yii::t('admin', 'Sign in to start your session'); ?></p>
        
        <?php $form = $this->beginWidget('CActiveForm', array(
            'id' => 'login-form',
            'enableClientValidation' => true,
            'enableAjaxValidation' => true,
            'clientOptions' => array(
                'validateOnSubmit' => true,
                'validateOnChange' => false,
            ),
        )); ?>
        
        <!-- Username Field -->
        <div class="input-group mb-3 <?php echo $model->hasErrors('username') ? 'has-error' : ''; ?>">
            <?php echo $form->textField($model, 'username', array(
                'class' => 'form-control',
                'placeholder' => Yii::t('admin', 'Username'),
                'autofocus' => true,
            )); ?>
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-user"></span>
                </div>
            </div>
        </div>
        <?php echo $form->error($model, 'username', array('class' => 'help-block text-danger mb-3')); ?>
        
        <!-- Password Field -->
        <div class="input-group mb-3 <?php echo $model->hasErrors('password') ? 'has-error' : ''; ?>">
            <?php echo $form->passwordField($model, 'password', array(
                'class' => 'form-control',
                'placeholder' => Yii::t('admin', 'Password'),
            )); ?>
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-lock"></span>
                </div>
            </div>
        </div>
        <?php echo $form->error($model, 'password', array('class' => 'help-block text-danger mb-3')); ?>
        
        <div class="row">
            <div class="col-8">
                <!-- Remember Me Checkbox -->
                <div class="icheck-primary">
                    <?php echo $form->checkBox($model, 'rememberMe', array(
                        'id' => 'remember',
                    )); ?>
                    <label for="remember">
                        <?php echo Yii::t('admin', 'Remember Me'); ?>
                    </label>
                </div>
            </div>
            <div class="col-4">
                <?php echo CHtml::submitButton(Yii::t('admin', 'Sign In'), array(
                    'class' => 'btn btn-primary btn-block',
                )); ?>
            </div>
        </div>
        
        <?php $this->endWidget(); ?>
    </div>
</div>

<style>
    .login-card-body {
        border-radius: 10px;
    }
    
    .login-box-msg {
        margin-bottom: 20px;
        text-align: center;
        color: #666;
    }
    
    .has-error .form-control {
        border-color: #dc3545;
    }
    
    .help-block {
        font-size: 0.875rem;
        margin-top: -10px;
    }
    
    /* iCheck styling */
    .icheck-primary {
        position: relative;
        padding-left: 25px;
    }
    
    .icheck-primary input[type="checkbox"] {
        position: absolute;
        left: 0;
        top: 3px;
    }
    
    .icheck-primary label {
        cursor: pointer;
        margin-bottom: 0;
    }
</style>

