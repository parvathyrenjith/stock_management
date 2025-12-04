<?php
/**
 * Customer View (Detail) Page
 * 
 * Displays detailed information about a single customer.
 * 
 * @var CustomerController $this The controller instance
 * @var Customer $model The customer model
 */
?>

<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-user mr-2"></i>
                    <?php echo Yii::t('admin', 'Customer Details'); ?>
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
                    <div class="col-md-3 text-center">
                        <!-- Customer Avatar -->
                        <div class="mb-3">
                            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" 
                                 style="width: 100px; height: 100px; font-size: 2.5rem;">
                                <?php echo strtoupper(substr($model->name, 0, 1)); ?>
                            </div>
                        </div>
                        <h4><?php echo CHtml::encode($model->name); ?></h4>
                        <?php echo $model->getStatusBadge(); ?>
                    </div>
                    
                    <div class="col-md-9">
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
                                        <i class="fas fa-user mr-2"></i>
                                        <?php echo $model->getAttributeLabel('name'); ?>
                                    </th>
                                    <td><?php echo CHtml::encode($model->name); ?></td>
                                </tr>
                                <tr>
                                    <th>
                                        <i class="fas fa-envelope mr-2"></i>
                                        <?php echo $model->getAttributeLabel('email'); ?>
                                    </th>
                                    <td>
                                        <?php echo CHtml::mailto(CHtml::encode($model->email), $model->email); ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        <i class="fas fa-phone mr-2"></i>
                                        <?php echo $model->getAttributeLabel('phone'); ?>
                                    </th>
                                    <td>
                                        <a href="tel:<?php echo CHtml::encode($model->phone); ?>">
                                            <?php echo CHtml::encode($model->phone); ?>
                                        </a>
                                    </td>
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
                            <?php echo Yii::t('admin', 'Edit Customer'); ?>
                        </a>
                        
                        <?php echo CHtml::link(
                            '<i class="fas fa-trash mr-1"></i>' . Yii::t('admin', 'Delete Customer'),
                            '#',
                            array(
                                'class' => 'btn btn-danger',
                                'onclick' => 'if(confirm("' . Yii::t('admin', 'Are you sure you want to delete this customer?') . '")) { 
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

