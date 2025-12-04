<?php
/**
 * Flash Messages Partial View
 * 
 * Displays flash messages using AdminLTE alert styling.
 */

// Define flash types and their corresponding Bootstrap/AdminLTE alert classes
$flashTypes = array(
    'success' => array('class' => 'alert-success', 'icon' => 'fa-check-circle'),
    'error' => array('class' => 'alert-danger', 'icon' => 'fa-times-circle'),
    'warning' => array('class' => 'alert-warning', 'icon' => 'fa-exclamation-triangle'),
    'info' => array('class' => 'alert-info', 'icon' => 'fa-info-circle'),
);

foreach ($flashTypes as $type => $config): 
    if (Yii::app()->user->hasFlash($type)):
?>
<div class="alert <?php echo $config['class']; ?> alert-dismissible flash-message">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
    <i class="icon fas <?php echo $config['icon']; ?>"></i>
    <?php echo CHtml::encode(Yii::app()->user->getFlash($type)); ?>
</div>
<?php 
    endif;
endforeach; 
?>

