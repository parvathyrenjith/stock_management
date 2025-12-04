<?php
/**
 * Login Page Layout Template
 * 
 * Minimal layout for login and error pages using AdminLTE styling.
 * 
 * @var CController $this The controller instance
 * @var string $content The view content to render
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title><?php echo CHtml::encode($this->pageTitle); ?> | <?php echo CHtml::encode(Yii::app()->name); ?></title>
    
    <!-- Google Fonts - Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Bootstrap 4 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    
    <!-- AdminLTE Styles (CDN) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    
    <!-- Custom Login Styles -->
    <style>
        .login-page {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .login-box {
            width: 400px;
            max-width: 95%;
        }
        
        .login-card-body {
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        }
        
        .login-logo {
            margin-bottom: 25px;
        }
        
        .login-logo a {
            color: #fff;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            font-size: 2rem;
            font-weight: 300;
        }
        
        .login-logo i {
            font-size: 2.5rem;
            margin-right: 10px;
            vertical-align: middle;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #5a6fd6 0%, #6a4190 100%);
        }
        
        .has-error .form-control {
            border-color: #dc3545;
        }
        
        .has-error .help-block {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 5px;
        }
        
        .flash-message {
            margin-bottom: 15px;
        }
        
        .login-box-msg {
            padding: 0 20px 20px;
            text-align: center;
            color: #666;
        }
        
        .input-group-text {
            background-color: transparent;
            border-left: none;
        }
        
        .form-control:focus + .input-group-append .input-group-text {
            border-color: #80bdff;
        }
        
        /* iCheck styling */
        .icheck-primary {
            padding-left: 0;
        }
        
        .icheck-primary input[type="checkbox"] {
            margin-right: 8px;
        }
        
        .icheck-primary label {
            cursor: pointer;
            margin-bottom: 0;
            font-weight: normal;
        }
    </style>
</head>
<body class="hold-transition login-page">
    <div class="login-box">
        <!-- Logo -->
        <div class="login-logo">
            <a href="<?php echo $this->createUrl('site/index'); ?>">
                <i class="fas fa-cogs"></i>
                <?php echo CHtml::encode(Yii::app()->name); ?>
            </a>
        </div>
        
        <!-- Flash Messages -->
        <?php $this->renderPartial('//layouts/_flash'); ?>
        
        <!-- Page Content -->
        <?php echo $content; ?>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App (CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>
