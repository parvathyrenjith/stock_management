<?php
/**
 * Yii 1.1 Main Configuration File
 * 
 * This is the main configuration for the Admin Panel with AdminLTE theme.
 * Adjust database credentials and other settings for your environment.
 */

// Uncomment the following to define a path alias
// Yii::setPathOfAlias('local','path/to/local-folder');

return array(
    'basePath' => dirname(__FILE__) . DIRECTORY_SEPARATOR . '..',
    'name' => 'Admin Panel',
    'defaultController' => 'site',

    // Preloading 'log' component
    'preload' => array('log'),

    // Autoloading model and component classes
    'import' => array(
        'application.models.*',
        'application.components.*',
    ),

    // Application modules
    'modules' => array(
        // Uncomment to enable Gii tool in development
        // 'gii' => array(
        //     'class' => 'system.gii.GiiModule',
        //     'password' => 'your-gii-password',
        //     'ipFilters' => array('127.0.0.1', '::1'),
        // ),
    ),

    // Application components
    'components' => array(
        
        // User component for admin authentication
        'user' => array(
            'class' => 'CWebUser',
            'allowAutoLogin' => true,
            'loginUrl' => array('site/login'),
            'stateKeyPrefix' => 'admin_',
        ),

        // URL Manager with clean URLs
        'urlManager' => array(
            'urlFormat' => 'path',
            'showScriptName' => false,
            'caseSensitive' => false,
            'rules' => array(
                // Site routes
                'login' => 'site/login',
                'logout' => 'site/logout',
                
                // Customer CRUD routes
                'customer' => 'customer/index',
                'customer/create' => 'customer/create',
                'customer/view/<id:\d+>' => 'customer/view',
                'customer/update/<id:\d+>' => 'customer/update',
                'customer/delete/<id:\d+>' => 'customer/delete',
                
                // Stock CRUD routes
                'stock' => 'stock/index',
                'stock/create' => 'stock/create',
                'stock/view/<id:\d+>' => 'stock/view',
                'stock/update/<id:\d+>' => 'stock/update',
                'stock/delete/<id:\d+>' => 'stock/delete',
                
                // Sale routes
                'sale' => 'sale/index',
                'sale/create' => 'sale/create',
                'sale/view/<id:\d+>' => 'sale/view',
                'sale/delete/<id:\d+>' => 'sale/delete',
                'sale/get-customer' => 'sale/getCustomer',
                'sale/get-product' => 'sale/getProduct',
                
                // Default route pattern
                '<controller:\w+>/<action:\w+>/<id:\d+>' => '<controller>/<action>',
                '<controller:\w+>/<action:\w+>' => '<controller>/<action>',
            ),
        ),

        // Database connection (supports Docker environment variables)
        'db' => array(
            'class' => 'CDbConnection',
            'connectionString' => 'mysql:host=' . (getenv('DB_HOST') ?: '127.0.0.1') . ';port=3306;dbname=' . (getenv('DB_NAME') ?: 'stock_management'),
            'emulatePrepare' => true,
            'username' => getenv('DB_USER') ?: 'root',
            'password' => getenv('DB_PASSWORD') ?: 'flock6454',
            'charset' => 'utf8mb4',
            'tablePrefix' => '',
            // Enable query logging in development
            'enableProfiling' => YII_DEBUG,
            'enableParamLogging' => YII_DEBUG,
        ),

        // Error handler
        'errorHandler' => array(
            'errorAction' => 'site/error',
        ),

        // Logging
        'log' => array(
            'class' => 'CLogRouter',
            'routes' => array(
                array(
                    'class' => 'CFileLogRoute',
                    'levels' => 'error, warning',
                ),
                // Uncomment to show log messages on web pages (development only)
                // array(
                //     'class' => 'CWebLogRoute',
                //     'levels' => 'error, warning, trace, info',
                // ),
            ),
        ),

        // Session configuration
        'session' => array(
            'class' => 'CHttpSession',
            'cookieMode' => 'only',
            'cookieParams' => array(
                'httponly' => true,
                'secure' => false, // Set to true in production with HTTPS
            ),
        ),

        // Security manager
        'securityManager' => array(
            'cryptAlgorithm' => 'rijndael-128',
        ),

        // Client script manager
        'clientScript' => array(
            'class' => 'CClientScript',
        ),

        // Asset manager
        'assetManager' => array(
            'basePath' => dirname(__FILE__) . '/../../assets',
            'baseUrl' => '/assets',
        ),

        // Message translations
        'messages' => array(
            'class' => 'CPhpMessageSource',
            'basePath' => dirname(__FILE__) . '/../messages',
        ),
    ),

    // Application-level parameters
    'params' => array(
        // Admin email for system notifications
        'adminEmail' => 'admin@example.com',
        
        // Default page size for grids
        'defaultPageSize' => 20,
        
        // Available page sizes
        'pageSizeOptions' => array(10, 20, 50, 100),
        
        // Login throttling settings
        'loginThrottle' => array(
            'maxAttempts' => 5,
            'lockoutTime' => 900, // 15 minutes in seconds
        ),
        
        // AdminLTE asset paths
        'adminlte' => array(
            'cssPath' => '/assets/adminlte/css',
            'jsPath' => '/assets/adminlte/js',
            'imgPath' => '/assets/adminlte/img',
        ),
    ),
);

