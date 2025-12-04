<?php
/**
 * Sale Index View
 * 
 * @var SaleController $this
 * @var Sale $model
 * @var float $totalSales
 * @var int $todaySales
 */
?>

<div class="row">
    <div class="col-12">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-cash-register mr-2"></i>
                    <?php echo Yii::t('admin', 'Sales List'); ?>
                </h3>
                <div class="card-tools">
                    <a href="<?php echo $this->createUrl('create'); ?>" class="btn btn-success btn-sm">
                        <i class="fas fa-plus mr-1"></i>
                        <?php echo Yii::t('admin', 'Add Sale'); ?>
                    </a>
                </div>
            </div>
            
            <div class="card-body">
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
                        <?php echo Yii::t('admin', 'No sales found.'); ?>
                    </div>
                    <?php else: ?>
                    <table class="table table-bordered table-striped table-hover">
                        <thead>
                            <tr class="bg-light">
                                <th style="width: 80px;">Sale #</th>
                                <th><?php echo Yii::t('admin', 'Customer'); ?></th>
                                <th style="width: 80px;"><?php echo Yii::t('admin', 'Items'); ?></th>
                                <th style="width: 120px;"><?php echo Yii::t('admin', 'Total'); ?></th>
                                <th style="width: 150px;"><?php echo Yii::t('admin', 'Date'); ?></th>
                                <th style="width: 120px;"><?php echo Yii::t('admin', 'Actions'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data as $sale): ?>
                            <tr>
                                <td>#<?php echo $sale->id; ?></td>
                                <td><?php echo $sale->customer ? CHtml::encode($sale->customer->name) : '-'; ?></td>
                                <td><?php echo count($sale->items); ?></td>
                                <td class="font-weight-bold text-success"><?php echo $sale->getFormattedTotal(); ?></td>
                                <td><?php echo date('M d, Y H:i', strtotime($sale->created_at)); ?></td>
                                <td>
                                    <a href="<?php echo $this->createUrl('view', array('id' => $sale->id)); ?>" 
                                       class="btn btn-info btn-sm" title="<?php echo Yii::t('admin', 'View'); ?>">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <button type="button" class="btn btn-danger btn-sm btn-delete-sale" 
                                            data-id="<?php echo $sale->id; ?>"
                                            data-url="<?php echo $this->createUrl('delete', array('id' => $sale->id)); ?>"
                                            title="<?php echo Yii::t('admin', 'Delete'); ?>">
                                        <i class="fas fa-trash"></i>
                                    </button>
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
                            echo Yii::t('admin', 'Showing {start}-{end} of {count} sales', array(
                                '{start}' => $start,
                                '{end}' => $end,
                                '{count}' => $itemCount,
                            ));
                            ?>
                        </div>
                        <?php if ($pagination->getPageCount() > 1): ?>
                        <ul class="pagination pagination-sm m-0 float-right">
                            <?php for ($i = 0; $i < $pagination->getPageCount(); $i++): ?>
                            <li class="page-item <?php echo ($i == $pagination->getCurrentPage()) ? 'active' : ''; ?>">
                                <a class="page-link" href="<?php echo $this->createUrl('index', array_merge($_GET, array('Sale_page' => $i + 1))); ?>">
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

<!-- Hidden Delete Form -->
<form id="delete-sale-form" method="post" style="display:none;">
    <input type="hidden" name="<?php echo Yii::app()->request->csrfTokenName; ?>" value="<?php echo Yii::app()->request->csrfToken; ?>">
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle delete button clicks
    document.querySelectorAll('.btn-delete-sale').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var url = this.getAttribute('data-url');
            
            if (confirm('<?php echo Yii::t('admin', 'Are you sure you want to delete this sale? Stock will be restored.'); ?>')) {
                var form = document.getElementById('delete-sale-form');
                form.action = url;
                form.submit();
            }
        });
    });
});
</script>
