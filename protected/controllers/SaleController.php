<?php
/**
 * SaleController handles sales operations.
 
 * @package    application.controllers
 * @author     Parvathy Krishnan
 * @created    December 04, 2025
 * @copyright  2025
 */
class SaleController extends AdminController
{
    /**
     * Displays the sales list.
     */
    public function actionIndex()
    {
        $this->pageTitle = Yii::t('admin', 'Sales Management');
        $this->breadcrumbs = array(
            Yii::t('admin', 'Sales'),
        );

        $model = new Sale('search');
        $model->unsetAttributes();

        if (isset($_GET['Sale'])) {
            $model->attributes = $_GET['Sale'];
        }

        // Get summary stats
        $totalSales = Sale::getTotalSalesAmount();
        $todaySales = Sale::getTodaySalesCount();

        $this->render('index', array(
            'model' => $model,
            'totalSales' => $totalSales,
            'todaySales' => $todaySales,
        ));
    }

    /**
     * Creates a new sale.
     */
    public function actionCreate()
    {
        $this->pageTitle = Yii::t('admin', 'Add Sale');
        $this->breadcrumbs = array(
            Yii::t('admin', 'Sales') => array('index'),
            Yii::t('admin', 'Create'),
        );

        $model = new Sale;

        if (isset($_POST['Sale'])) {
            $model->attributes = $_POST['Sale'];
            
            // Start transaction
            $transaction = Yii::app()->db->beginTransaction();
            try {
                if ($model->save()) {
                    // Save sale items
                    $items = isset($_POST['SaleItems']) ? $_POST['SaleItems'] : array();
                    $totalAmount = 0;
                    
                    foreach ($items as $itemData) {
                        if (!empty($itemData['stock_id']) && !empty($itemData['quantity'])) {
                            $stock = Stock::model()->findByPk($itemData['stock_id']);
                            if ($stock) {
                                $requestedQty = (int)$itemData['quantity'];
                                
                                // Check if enough stock is available
                                if ($stock->quantity < $requestedQty) {
                                    throw new Exception(Yii::t('admin', 'Insufficient stock for {product}. Available: {available}, Requested: {requested}', array(
                                        '{product}' => $stock->name,
                                        '{available}' => $stock->quantity,
                                        '{requested}' => $requestedQty,
                                    )));
                                }
                                
                                $item = new SaleItem;
                                $item->sale_id = $model->id;
                                $item->stock_id = $itemData['stock_id'];
                                $item->quantity = $requestedQty;
                                $item->unit_price = $stock->price;
                                $item->total_price = $item->quantity * $item->unit_price;
                                
                                if (!$item->save()) {
                                    throw new Exception('Failed to save sale item');
                                }
                                
                                // Reduce stock quantity
                                $stock->quantity -= $requestedQty;
                                if (!$stock->save(false, array('quantity', 'updated_at'))) {
                                    throw new Exception('Failed to update stock quantity');
                                }
                                
                                $totalAmount += $item->total_price;
                            }
                        }
                    }
                    
                    // Update sale total
                    $model->total_amount = $totalAmount;
                    $model->save(false, array('total_amount'));
                    
                    $transaction->commit();
                    
                    $this->setSuccessMessage(Yii::t('admin', 'Sale has been created successfully. Total: ${total}', array(
                        '{total}' => number_format($totalAmount, 2)
                    )));
                    $this->redirect(array('view', 'id' => $model->id));
                }
            } catch (Exception $e) {
                $transaction->rollback();
                $this->setErrorMessage(Yii::t('admin', 'Failed to create sale: ') . $e->getMessage());
            }
        }

        // Get customers and products for dropdowns
        $customers = Customer::model()->findAll(array('order' => 'name ASC'));
        $products = Stock::model()->findAll(array(
            'condition' => 'quantity > 0',
            'order' => 'name ASC'
        ));

        $this->render('create', array(
            'model' => $model,
            'customers' => $customers,
            'products' => $products,
        ));
    }

    /**
     * Views a sale.
     */
    public function actionView($id)
    {
        $model = $this->loadModel('Sale', $id);

        $this->pageTitle = Yii::t('admin', 'View Sale #{id}', array('{id}' => $model->id));
        $this->breadcrumbs = array(
            Yii::t('admin', 'Sales') => array('index'),
            'Sale #' . $model->id,
        );

        $this->render('view', array(
            'model' => $model,
        ));
    }

    /**
     * Deletes a sale and restores stock quantities.
     */
    public function actionDelete($id)
    {
        if (Yii::app()->request->isPostRequest) {
            $model = $this->loadModel('Sale', $id);
            
            // Start transaction
            $transaction = Yii::app()->db->beginTransaction();
            try {
                // Restore stock quantities for each sale item
                $saleItems = SaleItem::model()->findAll('sale_id = :sale_id', array(':sale_id' => $id));
                foreach ($saleItems as $item) {
                    $stock = Stock::model()->findByPk($item->stock_id);
                    if ($stock) {
                        $stock->quantity += $item->quantity;
                        $stock->save(false, array('quantity', 'updated_at'));
                    }
                }
                
                // Delete sale items
                SaleItem::model()->deleteAll('sale_id = :sale_id', array(':sale_id' => $id));
                
                if ($model->delete()) {
                    $transaction->commit();
                    $this->setSuccessMessage(Yii::t('admin', 'Sale has been deleted and stock restored successfully.'));
                } else {
                    throw new Exception('Failed to delete sale');
                }
            } catch (Exception $e) {
                $transaction->rollback();
                $this->setErrorMessage(Yii::t('admin', 'Failed to delete sale: ') . $e->getMessage());
            }

            if (Yii::app()->request->isAjaxRequest) {
                echo json_encode(array('success' => true));
                Yii::app()->end();
            }

            $this->redirect(array('index'));
        }
        throw new CHttpException(400, 'Invalid request');
    }

    /**
     * AJAX: Get customer details.
     */
    public function actionGetCustomer($id = null)
    {
        // Set JSON header
        header('Content-Type: application/json');
        header('Cache-Control: no-cache, must-revalidate');
        
        // Get ID from parameter or GET
        if ($id === null) {
            $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        }
        
        // Find customer
        if ($id) {
            // Use direct query to avoid scope issues
            $customer = Yii::app()->db->createCommand()
                ->select('id, name, email, phone')
                ->from('customers')
                ->where('id = :id AND status = 1', array(':id' => $id))
                ->queryRow();
            
            if ($customer) {
                echo CJSON::encode(array(
                    'success' => true,
                    'id' => $customer['id'],
                    'name' => $customer['name'],
                    'email' => $customer['email'],
                    'phone' => $customer['phone'],
                ));
                Yii::app()->end();
            }
        }
        
        echo CJSON::encode(array(
            'success' => false, 
            'email' => '', 
            'phone' => '',
            'error' => 'Customer not found'
        ));
        Yii::app()->end();
    }

    /**
     * AJAX: Get product details (price and available quantity).
     */
    public function actionGetProduct($id = null)
    {
        header('Content-Type: application/json');
        
        if ($id === null) {
            $id = isset($_GET['id']) ? $_GET['id'] : null;
        }
        
        if ($id) {
            $product = Stock::model()->findByPk($id);
            if ($product) {
                echo CJSON::encode(array(
                    'success' => true,
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $product->quantity,
                    'formatted_price' => $product->getFormattedPrice(),
                ));
                Yii::app()->end();
            }
        }
        
        echo CJSON::encode(array('success' => false));
        Yii::app()->end();
    }

    /**
     * Override access rules to allow AJAX actions.
     */
    public function accessRules()
    {
        return array(
            array('allow',
                'actions' => array('index', 'create', 'view', 'delete', 'getCustomer', 'getProduct'),
                'users' => array('@'),
            ),
            array('deny',
                'users' => array('*'),
            ),
        );
    }

    /**
     * Override filters to skip CSRF for AJAX JSON endpoints.
     */
    public function filters()
    {
        return array(
            'accessControl',
            'postOnly + delete',
        );
    }
}

