<?php
/**
 * Error View
 * 
 * Displays error messages to the user.
 * 
 * @var SiteController $this The controller instance
 * @var int $code The error code
 * @var string $message The error message
 */
?>

<div class="error-page">
    <h2 class="headline text-warning"><?php echo CHtml::encode($code); ?></h2>
    
    <div class="error-content">
        <h3>
            <i class="fas fa-exclamation-triangle text-warning"></i> 
            <?php echo Yii::t('admin', 'Oops! Something went wrong.'); ?>
        </h3>
        
        <p>
            <?php echo CHtml::encode($message); ?>
        </p>
        
        <p>
            <?php echo Yii::t('admin', 'Meanwhile, you may'); ?> 
            <a href="<?php echo $this->createUrl('site/index'); ?>">
                <?php echo Yii::t('admin', 'return to the dashboard'); ?>
            </a>
            <?php echo Yii::t('admin', 'or try using the search form.'); ?>
        </p>
    </div>
</div>

<style>
    .error-page {
        text-align: center;
        padding: 100px 0;
    }
    
    .error-page .headline {
        font-size: 100px;
        font-weight: 300;
    }
    
    .error-page .error-content {
        margin-left: auto;
        margin-right: auto;
        max-width: 600px;
    }
    
    .error-page .error-content h3 {
        margin-bottom: 20px;
    }
</style>

