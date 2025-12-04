<?php
/**
 * Yii 1.1 Application Entry Point
 * 
 * This is the entry script for the admin application.
 * 
 * Change the following settings for production:
 * - Set YII_DEBUG to false
 * - Set YII_TRACE_LEVEL to 0
 */

// Enable debugging (set to false in production)
defined('YII_DEBUG') or define('YII_DEBUG', true);

// Trace level for debugging (set to 0 in production)
defined('YII_TRACE_LEVEL') or define('YII_TRACE_LEVEL', 3);

// Path to Yii framework
// Update this path to match your Yii installation
$yii = dirname(__FILE__) . '/protected/vendor/yiisoft/yii/framework/yii.php';

// Alternative common paths:
// $yii = dirname(__FILE__) . '/../yii/framework/yii.php';
// $yii = '/path/to/yii/framework/yii.php';

// Check if Yii framework exists
if (!file_exists($yii)) {
    die('Please install Yii framework and update the path in index.php');
}

// Main configuration file
$config = dirname(__FILE__) . '/protected/config/main.php';

// Include Yii bootstrap
require_once($yii);

// Create and run the application
Yii::createWebApplication($config)->run();

