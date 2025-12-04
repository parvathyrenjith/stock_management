<?php
/**
 * SiteController handles site-wide actions like login, logout, and errors.

 * @author     Parvathy Krishnan
 * @created    December 04, 2025
 * @copyright  2025
 */
class SiteController extends CController
{
    /**
     * @var string The default layout for this controller
     */
    public $layout = '//layouts/admin';

    /**
     * @var array Breadcrumbs for the current page
     */
    public $breadcrumbs = array();

    /**
     * @var string The current page title
     */
    public $pageTitle = '';

    /**
     * Specifies the access control rules.
     * 
     * @return array Access control rules
     */
    public function accessRules()
    {
        return array(
            array('allow',
                'actions' => array('login', 'error'),
                'users' => array('*'),
            ),
            array('allow',
                'actions' => array('logout', 'index'),
                'users' => array('@'),
            ),
            array('deny',
                'users' => array('*'),
            ),
        );
    }

    /**
     * Declares class-based actions.
     * 
     * @return array Actions configuration
     */
    public function actions()
    {
        return array(
            // captcha action for future use
            'captcha' => array(
                'class' => 'CCaptchaAction',
                'backColor' => 0xFFFFFF,
            ),
        );
    }

    /**
     * Returns the filter configuration.
     * 
     * @return array Filter configuration
     */
    public function filters()
    {
        return array(
            'accessControl',
        );
    }

    /**
     * Displays the admin dashboard (index page).
     */
    public function actionIndex()
    {
        // Redirect to customer index as the main dashboard
        $this->redirect(array('customer/index'));
    }

    /**
     * Displays the login page and handles login submission.
     */
    public function actionLogin()
    {
        // Redirect if already logged in
        if (!Yii::app()->user->isGuest) {
            $this->redirect(Yii::app()->user->returnUrl);
        }

        // Use a minimal layout for login page
        $this->layout = '//layouts/login';
        $this->pageTitle = Yii::t('admin', 'Admin Login');

        $model = new LoginForm;

        // Handle AJAX validation
        if (isset($_POST['ajax']) && $_POST['ajax'] === 'login-form') {
            echo CActiveForm::validate($model);
            Yii::app()->end();
        }

        // Handle form submission
        if (isset($_POST['LoginForm'])) {
            $model->attributes = $_POST['LoginForm'];
            
            if ($model->validate() && $model->login()) {
                Yii::app()->user->setFlash('success', Yii::t('admin', 'Welcome back, {username}!', array(
                    '{username}' => Yii::app()->user->getState('username')
                )));
                $this->redirect(Yii::app()->user->returnUrl);
            }
        }

        $this->render('login', array('model' => $model));
    }

    /**
     * Logs out the current admin user and redirects to login page.
     */
    public function actionLogout()
    {
        Yii::app()->user->logout();
        Yii::app()->user->setFlash('info', Yii::t('admin', 'You have been logged out successfully.'));
        $this->redirect(array('site/login'));
    }

    /**
     * Displays the error page.
     * 
     * This is the action to handle external exceptions.
     */
    public function actionError()
    {
        $error = Yii::app()->errorHandler->error;

        if ($error) {
            // Use appropriate layout based on authentication status
            if (Yii::app()->user->isGuest) {
                $this->layout = '//layouts/login';
            }

            $this->pageTitle = Yii::t('admin', 'Error {code}', array('{code}' => $error['code']));

            if (Yii::app()->request->isAjaxRequest) {
                echo $error['message'];
            } else {
                $this->render('error', $error);
            }
        }
    }
}

