<?php
/**
 * StockController handles CRUD operations for stock/inventory items.
 
 * @author     Parvathy Krishnan
 * @created    December 04, 2025
 * @copyright  2025
 */
class StockController extends AdminController
{
    /**
     * Displays the stock list with search and pagination.
     */
    public function actionIndex()
    {
        $this->pageTitle = Yii::t('admin', 'Stock Management');
        $this->breadcrumbs = array(
            Yii::t('admin', 'Stocks'),
        );

        $model = new Stock('search');
        $model->unsetAttributes();

        // Apply search filters from GET parameters
        if (isset($_GET['Stock'])) {
            $model->attributes = $_GET['Stock'];
        }


        $this->render('index', array(
            'model' => $model
          
        ));
    }

    /**
     * Displays a single stock item's details.
     * 
     * @param int $id The stock ID
     */
    public function actionView($id)
    {
        $model = $this->loadModel('Stock', $id);

        $this->pageTitle = Yii::t('admin', 'View Stock: {name}', array('{name}' => $model->name));
        $this->breadcrumbs = array(
            Yii::t('admin', 'Stocks') => array('index'),
            $model->name,
        );

        $this->render('view', array(
            'model' => $model,
        ));
    }

    /**
     * Creates a new stock item.
     */
    public function actionCreate()
    {
        $this->pageTitle = Yii::t('admin', 'Add Stock');
        $this->breadcrumbs = array(
            Yii::t('admin', 'Stocks') => array('index'),
            Yii::t('admin', 'Create'),
        );

        $model = new Stock;

        // Handle AJAX validation
        $this->performAjaxValidation($model, 'stock-form');

        // Handle form submission
        if (isset($_POST['Stock'])) {
            $model->attributes = $_POST['Stock'];

            if ($model->save()) {
                $this->setSuccessMessage(Yii::t('admin', 'Stock "{name}" has been added successfully.', array(
                    '{name}' => $model->name
                )));
                $this->redirect(array('view', 'id' => $model->id));
            } else {
                $this->setErrorMessage(Yii::t('admin', 'Failed to add stock. Please check the form for errors.'));
            }
        }

        $this->render('create', array(
            'model' => $model,
        ));
    }

    /**
     * Updates an existing stock item.
     * 
     * @param int $id The stock ID
     */
    public function actionUpdate($id)
    {
        $model = $this->loadModel('Stock', $id);

        $this->pageTitle = Yii::t('admin', 'Update Stock: {name}', array('{name}' => $model->name));
        $this->breadcrumbs = array(
            Yii::t('admin', 'Stocks') => array('index'),
            $model->name => array('view', 'id' => $model->id),
            Yii::t('admin', 'Update'),
        );

        // Handle AJAX validation
        $this->performAjaxValidation($model, 'stock-form');

        // Handle form submission
        if (isset($_POST['Stock'])) {
            $model->attributes = $_POST['Stock'];

            if ($model->save()) {
                $this->setSuccessMessage(Yii::t('admin', 'Stock "{name}" has been updated successfully.', array(
                    '{name}' => $model->name
                )));
                $this->redirect(array('view', 'id' => $model->id));
            } else {
                $this->setErrorMessage(Yii::t('admin', 'Failed to update stock. Please check the form for errors.'));
            }
        }

        $this->render('update', array(
            'model' => $model,
        ));
    }

    /**
     * Deletes a stock item.
     * 
     * Prevents deletion if product has existing sales.
     * 
     * @param int $id The stock ID
     */
    public function actionDelete($id)
    {
        if (Yii::app()->request->isPostRequest) {
            $model = $this->loadModel('Stock', $id);
            $name = $model->name;

            // Check if product has any sales
            $salesCount = SaleItem::model()->countByAttributes(array('stock_id' => $id));
            if ($salesCount > 0) {
                $this->setErrorMessage(Yii::t('admin', 'Cannot delete product "{name}". This product has been used in {count} sale(s). Please delete the sales first.', array(
                    '{name}' => $name,
                    '{count}' => $salesCount,
                )));
                
                // Handle AJAX request
                if (Yii::app()->request->isAjaxRequest) {
                    echo json_encode(array('success' => false, 'error' => 'Product has sales'));
                    Yii::app()->end();
                }
                
                $this->redirect(array('index'));
                return;
            }

            // Delete stock
            if ($model->delete()) {
                $this->setSuccessMessage(Yii::t('admin', 'Stock "{name}" has been deleted successfully.', array(
                    '{name}' => $name
                )));
            } else {
                $this->setErrorMessage(Yii::t('admin', 'Failed to delete stock.'));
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

    /**
     * Quick update quantity via AJAX.
     * 
     * @param int $id The stock ID
     */
    public function actionUpdateQuantity($id)
    {
        if (Yii::app()->request->isAjaxRequest && isset($_POST['quantity'])) {
            $model = $this->loadModel('Stock', $id);
            $model->quantity = (int)$_POST['quantity'];
            
            if ($model->save(false, array('quantity', 'updated_at'))) {
                echo json_encode(array(
                    'success' => true,
                    'quantity' => $model->quantity,
                    'stockLevel' => $model->getStockLevelBadge(),
                ));
            } else {
                echo json_encode(array('success' => false, 'error' => 'Failed to update'));
            }
            Yii::app()->end();
        }
        throw new CHttpException(400, 'Invalid request');
    }
}

