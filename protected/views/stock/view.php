<?php
/**
 * Stock View (Detail) Page
 * 
 * Displays detailed information about a single stock item.
 * 
 * @var StockController $this The controller instance
 * @var Stock $model The stock model
 */
?>

<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-box mr-2"></i>
                    <?php echo Yii::t('admin', 'Stock Details'); ?>
                </h3>
                <div class="card-tools">
                    <a href="<?php echo $this->createUrl('update', array('id' => $model->id)); ?>" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit mr-1"></i>
                        <?php echo Yii::t('admin', 'Edit'); ?>
                    </a>
                    <a href="<?php echo $this->createUrl('index'); ?>" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left mr-1"></i>
                        <?php echo Yii::t('admin', 'Back to List'); ?>
                    </a>
                </div>
            </div>
            
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <!-- Stock Icon -->
                        <div class="mb-3">
                            <div class="bg-primary text-white rounded d-inline-flex align-items-center justify-content-center" 
                                 style="width: 100px; height: 100px; font-size: 2.5rem;">
                                <i class="fas fa-box"></i>
                            </div>
                        </div>
                        <h4><?php echo CHtml::encode($model->name); ?></h4>
                        <?php echo $model->getStockLevelBadge(); ?>
                        
                        <!-- Quick Stats -->
                        <div class="mt-4">
                            <div class="info-box bg-light mb-2">
                                <span class="info-box-icon bg-info"><i class="fas fa-cubes"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text"><?php echo Yii::t('admin', 'Quantity'); ?></span>
                                    <span class="info-box-number"><?php echo $model->quantity; ?></span>
                                </div>
                            </div>
                            <div class="info-box bg-light mb-2">
                                <span class="info-box-icon bg-success"><i class="fas fa-dollar-sign"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text"><?php echo Yii::t('admin', 'Unit Price'); ?></span>
                                    <span class="info-box-number"><?php echo $model->getFormattedPrice(); ?></span>
                                </div>
                            </div>
                            <div class="info-box bg-light">
                                <span class="info-box-icon bg-warning"><i class="fas fa-calculator"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text"><?php echo Yii::t('admin', 'Total Value'); ?></span>
                                    <span class="info-box-number"><?php echo $model->getFormattedTotalValue(); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-8">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th style="width: 30%">
                                        <i class="fas fa-hashtag mr-2"></i>
                                        <?php echo $model->getAttributeLabel('id'); ?>
                                    </th>
                                    <td><?php echo CHtml::encode($model->id); ?></td>
                                </tr>
                                <tr>
                                    <th>
                                        <i class="fas fa-box mr-2"></i>
                                        <?php echo $model->getAttributeLabel('name'); ?>
                                    </th>
                                    <td><?php echo CHtml::encode($model->name); ?></td>
                                </tr>
                                <tr>
                                    <th>
                                        <i class="fas fa-align-left mr-2"></i>
                                        <?php echo $model->getAttributeLabel('description'); ?>
                                    </th>
                                    <td><?php echo $model->description ? CHtml::encode($model->description) : '<em class="text-muted">No description</em>'; ?></td>
                                </tr>
                                <tr>
                                    <th>
                                        <i class="fas fa-cubes mr-2"></i>
                                        <?php echo $model->getAttributeLabel('quantity'); ?>
                                    </th>
                                    <td>
                                        <?php echo $model->quantity; ?>
                                        <?php echo $model->getStockLevelBadge(); ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        <i class="fas fa-dollar-sign mr-2"></i>
                                        <?php echo $model->getAttributeLabel('price'); ?>
                                    </th>
                                    <td><?php echo $model->getFormattedPrice(); ?></td>
                                </tr>
                                <tr>
                                    <th>
                                        <i class="fas fa-calculator mr-2"></i>
                                        <?php echo Yii::t('admin', 'Total Value'); ?>
                                    </th>
                                    <td><strong><?php echo $model->getFormattedTotalValue(); ?></strong></td>
                                </tr>
                                <tr>
                                    <th>
                                        <i class="fas fa-calendar-plus mr-2"></i>
                                        <?php echo $model->getAttributeLabel('created_at'); ?>
                                    </th>
                                    <td><?php echo date('F d, Y \a\t h:i A', strtotime($model->created_at)); ?></td>
                                </tr>
                                <?php if ($model->updated_at): ?>
                                <tr>
                                    <th>
                                        <i class="fas fa-calendar-check mr-2"></i>
                                        <?php echo $model->getAttributeLabel('updated_at'); ?>
                                    </th>
                                    <td><?php echo date('F d, Y \a\t h:i A', strtotime($model->updated_at)); ?></td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="card-footer">
                <div class="row">
                    <div class="col-12 text-right">
                        <a href="<?php echo $this->createUrl('update', array('id' => $model->id)); ?>" class="btn btn-warning">
                            <i class="fas fa-edit mr-1"></i>
                            <?php echo Yii::t('admin', 'Edit Stock'); ?>
                        </a>
                        
                        <?php echo CHtml::link(
                            '<i class="fas fa-trash mr-1"></i>' . Yii::t('admin', 'Delete Stock'),
                            '#',
                            array(
                                'class' => 'btn btn-danger',
                                'onclick' => 'if(confirm("' . Yii::t('admin', 'Are you sure you want to delete this stock item?') . '")) { 
                                    document.getElementById("delete-form").submit(); 
                                } return false;',
                            )
                        ); ?>
                        
                        <!-- Hidden delete form -->
                        <?php echo CHtml::beginForm(array('delete', 'id' => $model->id), 'post', array('id' => 'delete-form')); ?>
                        <?php echo CHtml::endForm(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

