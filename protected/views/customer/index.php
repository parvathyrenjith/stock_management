<?php
/**
 * Customer Index View
 * 
 * Displays the list of customers with search, pagination, and actions.
 * 
 * @var CustomerController $this The controller instance
 * @var Customer $model The search model
 */
?>

<div class="row">
    <div class="col-12">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-users mr-2"></i>
                    <?php echo Yii::t('admin', 'Customer List'); ?>
                </h3>
                <div class="card-tools">
                    <a href="<?php echo $this->createUrl('create'); ?>" class="btn btn-success btn-sm">
                        <i class="fas fa-plus mr-1"></i>
                        <?php echo Yii::t('admin', 'Create Customer'); ?>
                    </a>
                </div>
            </div>
            
            <div class="card-body">
                <!-- Search Form -->
                <form method="get" action="<?php echo $this->createUrl('index'); ?>" id="customer-search-form">
                    <table class="table table-bordered">
                        <thead>
                            <tr class="bg-light">
                                <th style="width: 80px;">ID</th>
                                <th><?php echo Yii::t('admin', 'Name'); ?></th>
                                <th><?php echo Yii::t('admin', 'Email'); ?></th>
                                <th><?php echo Yii::t('admin', 'Phone'); ?></th>
                                <th style="width: 180px;"><?php echo Yii::t('admin', 'Actions'); ?></th>
                            </tr>
                            <tr class="filters">
                                <td></td>
                                <td>
                                    <input type="text" name="Customer[name]" value="<?php echo CHtml::encode($model->name); ?>" 
                                           class="form-control form-control-sm" placeholder="<?php echo Yii::t('admin', 'Search...'); ?>">
                                </td>
                                <td>
                                    <input type="text" name="Customer[email]" value="<?php echo CHtml::encode($model->email); ?>" 
                                           class="form-control form-control-sm" placeholder="<?php echo Yii::t('admin', 'Search...'); ?>">
                                </td>
                                <td>
                                    <input type="text" name="Customer[phone]" value="<?php echo CHtml::encode($model->phone); ?>" 
                                           class="form-control form-control-sm" placeholder="<?php echo Yii::t('admin', 'Search...'); ?>">
                                </td>
                                <td class="text-center">
                                    <button type="submit" class="btn btn-primary btn-sm" title="<?php echo Yii::t('admin', 'Search'); ?>">
                                        <i class="fas fa-search"></i>
                                    </button>
                                    <a href="<?php echo $this->createUrl('index'); ?>" class="btn btn-secondary btn-sm" title="<?php echo Yii::t('admin', 'Clear'); ?>">
                                        <i class="fas fa-times"></i>
                                    </a>
                                </td>
                            </tr>
                        </thead>
                    </table>
                </form>

                <!-- Data Table -->
                <div class="table-responsive">
                    <?php 
                    $dataProvider = $model->search();
                    $data = $dataProvider->getData();
                    $pagination = $dataProvider->getPagination();
                    $itemCount = $dataProvider->getTotalItemCount();
                    ?>
                    
                    <?php if (empty($data)): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle mr-2"></i>
                        <?php echo Yii::t('admin', 'No customers found.'); ?>
                    </div>
                    <?php else: ?>
                    <table class="table table-bordered table-striped table-hover">
                        <tbody>
                            <?php foreach ($data as $customer): ?>
                            <tr>
                                <td style="width: 80px;"><?php echo $customer->id; ?></td>
                                <td>
                                    <a href="<?php echo $this->createUrl('view', array('id' => $customer->id)); ?>">
                                        <?php echo CHtml::encode($customer->name); ?>
                                    </a>
                                </td>
                                <td>
                                    <a href="mailto:<?php echo CHtml::encode($customer->email); ?>">
                                        <?php echo CHtml::encode($customer->email); ?>
                                    </a>
                                </td>
                                <td><?php echo CHtml::encode($customer->phone); ?></td>
                                <td style="width: 180px;">
                                    <a href="<?php echo $this->createUrl('view', array('id' => $customer->id)); ?>" 
                                       class="btn btn-info btn-sm" title="<?php echo Yii::t('admin', 'View'); ?>">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="<?php echo $this->createUrl('update', array('id' => $customer->id)); ?>" 
                                       class="btn btn-warning btn-sm" title="<?php echo Yii::t('admin', 'Edit'); ?>">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="<?php echo $this->createUrl('delete', array('id' => $customer->id)); ?>" 
                                       class="btn btn-danger btn-sm" 
                                       title="<?php echo Yii::t('admin', 'Delete'); ?>"
                                       onclick="if(confirm('<?php echo Yii::t('admin', 'Are you sure you want to delete this customer?'); ?>')) { 
                                           var f = document.createElement('form'); 
                                           f.method = 'post'; 
                                           f.action = this.href; 
                                           var csrf = document.createElement('input');
                                           csrf.type = 'hidden';
                                           csrf.name = '<?php echo Yii::app()->request->csrfTokenName; ?>';
                                           csrf.value = '<?php echo Yii::app()->request->csrfToken; ?>';
                                           f.appendChild(csrf);
                                           document.body.appendChild(f);
                                           f.submit();
                                       } return false;">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    
                    <!-- Pagination -->
                    <div class="card-footer clearfix">
                        <div class="float-left text-muted">
                            <?php 
                            $start = $pagination->getOffset() + 1;
                            $end = min($pagination->getOffset() + $pagination->getPageSize(), $itemCount);
                            echo Yii::t('admin', 'Showing {start}-{end} of {count} customers', array(
                                '{start}' => $start,
                                '{end}' => $end,
                                '{count}' => $itemCount,
                            ));
                            ?>
                        </div>
                        <?php if ($pagination->getPageCount() > 1): ?>
                        <ul class="pagination pagination-sm m-0 float-right">
                            <?php for ($i = 0; $i < $pagination->getPageCount(); $i++): ?>
                            <li class="<?php echo ($i == $pagination->getCurrentPage()) ? 'active' : ''; ?>">
                                <a href="<?php echo $this->createUrl('index', array_merge($_GET, array('Customer_page' => $i + 1))); ?>">
                                    <?php echo $i + 1; ?>
                                </a>
                            </li>
                            <?php endfor; ?>
                        </ul>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Filter row styling */
    .filters td {
        padding: 8px !important;
        background-color: #f8f9fa;
    }
    .filters input.form-control {
        width: 100%;
    }
    
    /* Pagination styling */
    .pagination li a, .pagination li span {
        padding: 5px 10px;
        border: 1px solid #dee2e6;
        margin-left: -1px;
        color: #007bff;
        text-decoration: none;
        display: block;
    }
    .pagination li.active a {
        background-color: #007bff;
        border-color: #007bff;
        color: #fff;
    }
    .pagination li a:hover {
        background-color: #e9ecef;
    }
    
    /* Table header styling */
    thead th {
        font-weight: 600;
    }
</style>
