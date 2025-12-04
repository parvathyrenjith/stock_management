<?php
/**
 * CustomerController handles CRUD operations for customers.
 * 
 
 * 
 * @package    application.controllers
 * @author     Parvathy Krishnan
 * @created    December 04, 2025
 * @copyright  2025
 */
class CustomerController extends AdminController
{
    /**
     * Displays the customer list with search and pagination.
     */
    public function actionIndex()
    {
        $this->pageTitle = Yii::t('admin', 'Customer Management');
        $this->breadcrumbs = array(
            Yii::t('admin', 'Customers'),
        );

        $model = new Customer('search');
        $model->unsetAttributes();

        // Apply search filters from GET parameters
        if (isset($_GET['Customer'])) {
            $model->attributes = $_GET['Customer'];
        }

        $this->render('index', array(
            'model' => $model,
        ));
    }

    /**
     * Displays a single customer's details.
     * 
     * @param int $id The customer ID
     */
    public function actionView($id)
    {
        $model = $this->loadModel('Customer', $id);

        $this->pageTitle = Yii::t('admin', 'View Customer: {name}', array('{name}' => $model->name));
        $this->breadcrumbs = array(
            Yii::t('admin', 'Customers') => array('index'),
            $model->name,
        );

        $this->render('view', array(
            'model' => $model,
        ));
    }

    /**
     * Creates a new customer.
     */
    public function actionCreate()
    {
        $this->pageTitle = Yii::t('admin', 'Create Customer');
        $this->breadcrumbs = array(
            Yii::t('admin', 'Customers') => array('index'),
            Yii::t('admin', 'Create'),
        );

        $model = new Customer;
        
        $this->performAjaxValidation($model, 'customer-form');
        
        if (isset($_POST['Customer'])) {
            $model->attributes = $_POST['Customer'];

            if ($model->save()) {
                $this->setSuccessMessage(Yii::t('admin', 'Customer "{name}" has been created successfully.', array(
                    '{name}' => $model->name
                )));
                $this->redirect(array('view', 'id' => $model->id));
            } else {
                $this->setErrorMessage(Yii::t('admin', 'Failed to create customer. Please check the form for errors.'));
            }
        }

        $this->render('create', array(
            'model' => $model,
        ));
    }

    /**
     * Updates an existing customer.
     * 
     * @param int $id The customer ID
     */
    public function actionUpdate($id)
    {
        $model = $this->loadModel('Customer', $id);

        $this->pageTitle = Yii::t('admin', 'Update Customer: {name}', array('{name}' => $model->name));
        $this->breadcrumbs = array(
            Yii::t('admin', 'Customers') => array('index'),
            $model->name => array('view', 'id' => $model->id),
            Yii::t('admin', 'Update'),
        );

        // Handle AJAX validation
        $this->performAjaxValidation($model, 'customer-form');

        // Handle form submission
        if (isset($_POST['Customer'])) {
            $model->attributes = $_POST['Customer'];

            if ($model->save()) {
                $this->setSuccessMessage(Yii::t('admin', 'Customer "{name}" has been updated successfully.', array(
                    '{name}' => $model->name
                )));
                $this->redirect(array('view', 'id' => $model->id));
            } else {
                $this->setErrorMessage(Yii::t('admin', 'Failed to update customer. Please check the form for errors.'));
            }
        }

        $this->render('update', array(
            'model' => $model,
        ));
    }

    /**
     * Deletes a customer.
     * 
     * Prevents deletion if customer has existing sales.
     * 
     * @param int $id The customer ID
     */
    public function actionDelete($id)
    {
        // Verify CSRF token for non-AJAX requests
        if (Yii::app()->request->isPostRequest) {
            $model = $this->loadModel('Customer', $id);
            $name = $model->name;

            // Check if customer has any sales
            $salesCount = Sale::model()->countByAttributes(array('customer_id' => $id));
            if ($salesCount > 0) {
                $this->setErrorMessage(Yii::t('admin', 'Cannot delete customer "{name}". This customer has {count} sale(s) associated. Please delete the sales first.', array(
                    '{name}' => $name,
                    '{count}' => $salesCount,
                )));
                
                // Handle AJAX request
                if (Yii::app()->request->isAjaxRequest) {
                    echo json_encode(array('success' => false, 'error' => 'Customer has sales'));
                    Yii::app()->end();
                }
                
                $this->redirect(array('index'));
                return;
            }

            // Delete customer
            if ($model->delete()) {
                $this->setSuccessMessage(Yii::t('admin', 'Customer "{name}" has been deleted successfully.', array(
                    '{name}' => $name
                )));
            } else {
                $this->setErrorMessage(Yii::t('admin', 'Failed to delete customer.'));
            }

            // Handle AJAX request
            if (Yii::app()->request->isAjaxRequest) {
                echo json_encode(array('success' => true));
                Yii::app()->end();
            }

            $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('index'));
        } else {
            throw new CHttpException(400, Yii::t('admin', 'Invalid request. Please do not repeat this request again.'));
        }
    }

}

