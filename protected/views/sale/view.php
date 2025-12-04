<?php
/**
 * Sale View Page
 * 
 * @var SaleController $this
 * @var Sale $model
 */
?>

<div class="row">
    <div class="col-md-10 offset-md-1">
        <!-- Invoice Header -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-receipt mr-2"></i>
                    <?php echo Yii::t('admin', 'Sale Details'); ?> #<?php echo $model->id; ?>
                </h3>
                <div class="card-tools">
                    <a href="<?php echo $this->createUrl('create'); ?>" class="btn btn-primary btn-sm mr-2">
                        <i class="fas fa-plus mr-1"></i>
                        <?php echo Yii::t('admin', 'New Sale'); ?>
                    </a>
                    <a href="<?php echo $this->createUrl('index'); ?>" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left mr-1"></i>
                        <?php echo Yii::t('admin', 'Back to List'); ?>
                    </a>
                </div>
            </div>
            
            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        <!-- Invoice Info -->
                        <div class="row invoice-info">
                            <div class="col-sm-4 invoice-col">
                                <strong><?php echo Yii::t('admin', 'Customer'); ?></strong>
                                <address>
                                    <strong><?php echo $model->customer ? CHtml::encode($model->customer->name) : '-'; ?></strong><br>
                                    <?php if ($model->customer): ?>
                                    <i class="fas fa-envelope mr-1"></i> <?php echo CHtml::encode($model->customer->email); ?><br>
                                    <i class="fas fa-phone mr-1"></i> <?php echo CHtml::encode($model->customer->phone); ?>
                                    <?php endif; ?>
                                </address>
                            </div>
                            <div class="col-sm-4 invoice-col">
                                <strong><?php echo Yii::t('admin', 'Sale Info'); ?></strong>
                                <address>
                                    <strong>Sale #<?php echo $model->id; ?></strong><br>
                                    <?php echo Yii::t('admin', 'Date'); ?>: <?php echo date('F d, Y', strtotime($model->created_at)); ?><br>
                                    <?php echo Yii::t('admin', 'Time'); ?>: <?php echo date('h:i A', strtotime($model->created_at)); ?><br>
                                    <?php echo Yii::t('admin', 'Status'); ?>: <?php echo $model->getStatusBadge(); ?>
                                </address>
                            </div>
                            <div class="col-sm-4 invoice-col">
                                <div class="bg-light p-3 rounded text-center">
                                    <h6 class="text-muted mb-1"><?php echo Yii::t('admin', 'Total Amount'); ?></h6>
                                    <h2 class="text-success mb-0"><?php echo $model->getFormattedTotal(); ?></h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <hr>
                
                <!-- Items Table -->
                <div class="row">
                    <div class="col-12 table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 50px">#</th>
                                    <th><?php echo Yii::t('admin', 'Product'); ?></th>
                                    <th style="width: 100px" class="text-center"><?php echo Yii::t('admin', 'Quantity'); ?></th>
                                    <th style="width: 120px" class="text-right"><?php echo Yii::t('admin', 'Unit Price'); ?></th>
                                    <th style="width: 120px" class="text-right"><?php echo Yii::t('admin', 'Total'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1; foreach ($model->items as $item): ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td>
                                        <strong><?php echo $item->stock ? CHtml::encode($item->stock->name) : '-'; ?></strong>
                                        <?php if ($item->stock && $item->stock->description): ?>
                                        <br><small class="text-muted"><?php echo CHtml::encode($item->stock->description); ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center"><?php echo $item->quantity; ?></td>
                                    <td class="text-right"><?php echo $item->getFormattedUnitPrice(); ?></td>
                                    <td class="text-right font-weight-bold"><?php echo $item->getFormattedTotalPrice(); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Totals -->
                <div class="row">
                    <div class="col-6"></div>
                    <div class="col-6">
                        <table class="table">
                            <tr>
                                <th><?php echo Yii::t('admin', 'Items Count'); ?>:</th>
                                <td class="text-right"><?php echo count($model->items); ?></td>
                            </tr>
                            <tr class="bg-light">
                                <th style="font-size: 1.2rem;"><?php echo Yii::t('admin', 'Grand Total'); ?>:</th>
                                <td class="text-right" style="font-size: 1.5rem;">
                                    <strong class="text-success"><?php echo $model->getFormattedTotal(); ?></strong>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="card-footer">
                <div class="row">
                    <div class="col-12 text-right">
                        <button onclick="window.print();" class="btn btn-default">
                            <i class="fas fa-print mr-1"></i> <?php echo Yii::t('admin', 'Print'); ?>
                        </button>
                        <?php echo CHtml::link(
                            '<i class="fas fa-trash mr-1"></i>' . Yii::t('admin', 'Delete Sale'),
                            '#',
                            array(
                                'class' => 'btn btn-danger',
                                'onclick' => 'if(confirm("' . Yii::t('admin', 'Are you sure you want to delete this sale?') . '")) { 
                                    document.getElementById("delete-form").submit(); 
                                } return false;',
                            )
                        ); ?>
                        
                        <?php echo CHtml::beginForm(array('delete', 'id' => $model->id), 'post', array('id' => 'delete-form')); ?>
                        <?php echo CHtml::endForm(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .main-sidebar, .main-header, .main-footer, .card-tools, .card-footer, .breadcrumb {
        display: none !important;
    }
    .content-wrapper {
        margin-left: 0 !important;
    }
    .card {
        border: none !important;
        box-shadow: none !important;
    }
}

.invoice-col address {
    margin-top: 10px;
}
</style>

