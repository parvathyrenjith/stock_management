<?php
/**
 * AdminController is the base controller for all admin panel controllers.
 * 
 * Provides common functionality like authentication checks, layout configuration,
 * flash message helpers, and CSRF protection.
 * 
 * @package application.components
 */
class AdminController extends CController
{
    /**
     * @var string The default layout for admin views
     */
    public $layout = '//layouts/admin';

    /**
     * @var array The breadcrumbs for the current page
     */
    public $breadcrumbs = array();

    /**
     * @var string The current page title
     */
    public $pageTitle = '';

    /**
     * @var array Context menu items
     */
    public $menu = array();

    /**
     * Access control filter configuration.
     * 
     * @return array Action filters
     */
    public function filters()
    {
        return array(
            'accessControl',
            'postOnly + delete', // CSRF protection for delete actions
        );
    }

    /**
     * Default access rules requiring authentication for all actions.
     * Override in child controllers to customize.
     * 
     * @return array Access control rules
     */
    public function accessRules()
    {
        return array(
            array('allow',
                'users' => array('@'), // Only authenticated users
            ),
            array('deny',
                'users' => array('*'), // Deny all others
            ),
        );
    }

    /**
     * Initializes the controller.
     * Sets up common configurations and checks.
     */
    public function init()
    {
        parent::init();
        
        // Ensure CSRF validation is enabled
        Yii::app()->request->enableCsrfValidation = true;
    }

    /**
     * Handles before action event.
     * 
     * @param CAction $action The action to be executed
     * @return bool Whether the action should continue
     */
    protected function beforeAction($action)
    {
        // Set page title if not already set
        if (empty($this->pageTitle)) {
            $this->pageTitle = ucfirst($this->id) . ' - ' . ucfirst($action->id);
        }

        return parent::beforeAction($action);
    }

    /**
     * Sets a success flash message.
     * 
     * @param string $message The message to display
     */
    protected function setSuccessMessage($message)
    {
        Yii::app()->user->setFlash('success', $message);
    }

    /**
     * Sets an error flash message.
     * 
     * @param string $message The message to display
     */
    protected function setErrorMessage($message)
    {
        Yii::app()->user->setFlash('error', $message);
    }

    /**
     * Sets a warning flash message.
     * 
     * @param string $message The message to display
     */
    protected function setWarningMessage($message)
    {
        Yii::app()->user->setFlash('warning', $message);
    }

    /**
     * Sets an info flash message.
     * 
     * @param string $message The message to display
     */
    protected function setInfoMessage($message)
    {
        Yii::app()->user->setFlash('info', $message);
    }

    /**
     * Loads a model by ID with proper error handling.
     * 
     * @param string $modelClass The model class name
     * @param int $id The model ID
     * @param bool $throwException Whether to throw exception if not found
     * @return CActiveRecord|null The model instance
     * @throws CHttpException If model not found and throwException is true
     */
    protected function loadModel($modelClass, $id, $throwException = true)
    {
        $model = CActiveRecord::model($modelClass)->findByPk($id);
        
        if ($model === null && $throwException) {
            throw new CHttpException(404, Yii::t('admin', 'The requested record does not exist.'));
        }
        
        return $model;
    }

    /**
     * Performs AJAX validation for a model.
     * 
     * @param CActiveRecord $model The model to validate
     * @param string $formId The form DOM ID (optional)
     */
    protected function performAjaxValidation($model, $formId = null)
    {
        if (isset($_POST['ajax']) && ($formId === null || $_POST['ajax'] === $formId)) {
            echo CActiveForm::validate($model);
            Yii::app()->end();
        }
    }

    /**
     * Gets the current admin user model.
     * 
     * @return AdminUser|null The current admin user
     */
    protected function getAdminUser()
    {
        if (Yii::app()->user->isGuest) {
            return null;
        }
        
        return AdminUser::model()->findByPk(Yii::app()->user->id);
    }

    /**
     * Returns data for export functionality.
     * Override in child controllers as needed.
     * 
     * @param CActiveRecord $model The search model
     * @return CActiveDataProvider Data provider for export
     */
    protected function getExportData($model)
    {
        return $model->search();
    }

    /**
     * Exports data to CSV format.
     * 
     * @param array $data The data to export
     * @param array $columns Column definitions
     * @param string $filename The output filename
     */
    protected function exportToCsv($data, $columns, $filename)
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        // UTF-8 BOM for Excel compatibility
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));
        
        // Header row
        fputcsv($output, array_keys($columns));
        
        // Data rows
        foreach ($data as $row) {
            $rowData = array();
            foreach ($columns as $attribute => $label) {
                $rowData[] = isset($row[$attribute]) ? $row[$attribute] : '';
            }
            fputcsv($output, $rowData);
        }
        
        fclose($output);
        Yii::app()->end();
    }
}

