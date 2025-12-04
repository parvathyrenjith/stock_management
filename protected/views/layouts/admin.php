<?php
/**
 * AdminLTE Main Layout Template
 * 
 * This is the main layout for the admin panel using AdminLTE theme.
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
    
    <!-- CSRF Token for AJAX requests -->
    <meta name="csrf-token" content="<?php echo Yii::app()->request->csrfToken; ?>">
    
    <!-- Google Fonts - Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Bootstrap 4 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    
    <!-- AdminLTE Styles (CDN) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
    
    <!-- Custom Admin Styles -->
    <style>
        /* Sidebar customization */
        .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link.active {
            background-color: #007bff;
        }
        
        /* Card header styling */
        .card-primary:not(.card-outline) > .card-header {
            background-color: #007bff;
        }
        
        .card-warning:not(.card-outline) > .card-header {
            background-color: #ffc107;
        }
        
        /* Flash message styling */
        .flash-message {
            margin-bottom: 20px;
        }
        
        /* Form error styling */
        .has-error .help-block {
            color: #dc3545;
        }
        
        .has-error .form-control {
            border-color: #dc3545;
        }
        
        /* DataTable responsive fixes */
        .dataTables_wrapper .dataTables_length select {
            width: auto;
        }
        
        /* Button spacing in actions column */
        .btn-group .btn {
            margin-right: 2px;
        }
        
        /* Grid view buttons */
        .button-column a {
            margin-right: 5px;
        }
        
        /* Loading overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.8);
            z-index: 9999;
            display: none;
        }
        
        .loading-overlay .spinner-border {
            position: absolute;
            top: 50%;
            left: 50%;
            margin: -20px 0 0 -20px;
        }

        /* Pagination fixes */
        .pagination li {
            display: inline-block;
        }
        
        .pagination li a,
        .pagination li span {
            padding: 6px 12px;
            margin-left: -1px;
            color: #007bff;
            background-color: #fff;
            border: 1px solid #dee2e6;
            text-decoration: none;
            display: block;
        }
        
        .pagination li.active a,
        .pagination li.active span {
            background-color: #007bff;
            border-color: #007bff;
            color: #fff;
        }
        
        .pagination li a:hover {
            background-color: #e9ecef;
        }
        
        .pagination li:first-child a {
            border-radius: 4px 0 0 4px;
        }
        
        .pagination li:last-child a {
            border-radius: 0 4px 4px 0;
        }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
    <!-- Loading Overlay -->
    <div class="loading-overlay">
        <div class="spinner-border text-primary" role="status">
            <span class="sr-only"><?php echo Yii::t('admin', 'Loading...'); ?></span>
        </div>
    </div>

    <div class="wrapper">
        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                        <i class="fas fa-bars"></i>
                    </a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="<?php echo $this->createUrl('site/index'); ?>" class="nav-link">
                        <?php echo Yii::t('admin', 'Dashboard'); ?>
                    </a>
                </li>
            </ul>

            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" aria-expanded="false">
                        <i class="fas fa-user mr-1"></i>
                        <?php echo CHtml::encode(Yii::app()->user->getState('username', 'Admin')); ?>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a href="<?php echo $this->createUrl('site/logout'); ?>" class="dropdown-item">
                            <i class="fas fa-sign-out-alt mr-2"></i> <?php echo Yii::t('admin', 'Logout'); ?>
                        </a>
                    </div>
                </li>
            </ul>
        </nav>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->
            <a href="<?php echo $this->createUrl('site/index'); ?>" class="brand-link">
                <i class="fas fa-cogs brand-image ml-3" style="font-size: 1.5rem; margin-top: 3px;"></i>
                <span class="brand-text font-weight-light"><?php echo CHtml::encode(Yii::app()->name); ?></span>
            </a>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                        <!-- Dashboard -->
                        <li class="nav-item">
                            <a href="<?php echo $this->createUrl('site/index'); ?>" 
                               class="nav-link <?php echo ($this->id === 'site') ? 'active' : ''; ?>">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p><?php echo Yii::t('admin', 'Dashboard'); ?></p>
                            </a>
                        </li>
                        
                        <!-- Customers -->
                        <li class="nav-item">
                            <a href="<?php echo $this->createUrl('customer/index'); ?>" 
                               class="nav-link <?php echo ($this->id === 'customer') ? 'active' : ''; ?>">
                                <i class="nav-icon fas fa-users"></i>
                                <p><?php echo Yii::t('admin', 'Customers'); ?></p>
                            </a>
                        </li>
                        
                        <!-- Stocks / Inventory -->
                        <li class="nav-item">
                            <a href="<?php echo $this->createUrl('stock/index'); ?>" 
                               class="nav-link <?php echo ($this->id === 'stock') ? 'active' : ''; ?>">
                                <i class="nav-icon fas fa-boxes"></i>
                                <p><?php echo Yii::t('admin', 'Inventory'); ?></p>
                            </a>
                        </li>
                        
                        <!-- Sales -->
                        <li class="nav-item">
                            <a href="<?php echo $this->createUrl('sale/index'); ?>" 
                               class="nav-link <?php echo ($this->id === 'sale') ? 'active' : ''; ?>">
                                <i class="nav-icon fas fa-cash-register"></i>
                                <p><?php echo Yii::t('admin', 'Sales'); ?></p>
                            </a>
                        </li>
                    </ul>
                </nav>
                <!-- /.sidebar-menu -->
            </div>
            <!-- /.sidebar -->
        </aside>

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0"><?php echo CHtml::encode($this->pageTitle); ?></h1>
                        </div>
                        <div class="col-sm-6">
                            <!-- Breadcrumbs -->
                            <?php if (!empty($this->breadcrumbs)): ?>
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item">
                                    <a href="<?php echo $this->createUrl('site/index'); ?>">
                                        <i class="fas fa-home"></i>
                                    </a>
                                </li>
                                <?php foreach ($this->breadcrumbs as $label => $url): ?>
                                    <?php if (is_array($url)): ?>
                                    <li class="breadcrumb-item">
                                        <a href="<?php echo $this->createUrl($url[0], array_slice($url, 1)); ?>">
                                            <?php echo CHtml::encode($label); ?>
                                        </a>
                                    </li>
                                    <?php else: ?>
                                    <li class="breadcrumb-item active">
                                        <?php echo CHtml::encode($url); ?>
                                    </li>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </ol>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.content-header -->

            <!-- Main content -->
            <section class="content">
                <div class="container-fluid">
                    <!-- Flash Messages -->
                    <?php $this->renderPartial('//layouts/_flash'); ?>
                    
                    <!-- Page Content -->
                    <?php echo $content; ?>
                </div>
            </section>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->

        <!-- Main Footer -->
        <footer class="main-footer">
            <strong>&copy; <?php echo date('Y'); ?> <?php echo CHtml::encode(Yii::app()->name); ?>.</strong>
            All rights reserved.
            <div class="float-right d-none d-sm-inline-block">
                <b>Version</b> 1.0.0
            </div>
        </footer>
    </div>
    <!-- ./wrapper -->

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- jQuery BBQ plugin (required for Yii GridView) -->
    <script>
    // Minimal $.param.querystring polyfill for Yii CGridView
    (function($) {
        if (!$.param.querystring) {
            $.param.querystring = function(url, params) {
                if (typeof url === 'object') {
                    params = url;
                    url = window.location.href;
                }
                var urlParts = url.split('?');
                var baseUrl = urlParts[0];
                var existingParams = {};
                if (urlParts[1]) {
                    urlParts[1].split('&').forEach(function(pair) {
                        var parts = pair.split('=');
                        existingParams[decodeURIComponent(parts[0])] = decodeURIComponent(parts[1] || '');
                    });
                }
                $.extend(existingParams, params);
                var newParams = [];
                for (var key in existingParams) {
                    if (existingParams[key] !== '' && existingParams[key] !== undefined) {
                        newParams.push(encodeURIComponent(key) + '=' + encodeURIComponent(existingParams[key]));
                    }
                }
                return baseUrl + (newParams.length ? '?' + newParams.join('&') : '');
            };
        }
        if (!$.param.fragment) {
            $.param.fragment = function() { return ''; };
        }
    })(jQuery);
    </script>
    <!-- Bootstrap 4 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App (CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
    
    <!-- CSRF Token Setup for AJAX -->
    <script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
        },
        data: {
            '<?php echo Yii::app()->request->csrfTokenName; ?>': '<?php echo Yii::app()->request->csrfToken; ?>'
        }
    });
    
    // Show loading overlay on AJAX requests
    $(document).ajaxStart(function() {
        $('.loading-overlay').fadeIn(100);
    }).ajaxStop(function() {
        $('.loading-overlay').fadeOut(100);
    });
    
    // Delete confirmation
    function confirmDelete(url, message) {
        if (confirm(message || '<?php echo Yii::t('admin', 'Are you sure you want to delete this item?'); ?>')) {
            $.post(url, function(response) {
                location.reload();
            });
        }
        return false;
    }
    </script>
</body>
</html>
