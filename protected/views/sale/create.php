<?php
/**
 * Sale Create View
 * 
 * @var SaleController $this
 * @var Sale $model
 * @var Customer[] $customers
 * @var Stock[] $products
 */
?>

<div class="row">
    <div class="col-12">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-cash-register mr-2"></i>
                    <?php echo Yii::t('admin', 'Add Sale'); ?>
                </h3>
                <div class="card-tools">
                    <a href="<?php echo $this->createUrl('index'); ?>" class="btn btn-primary btn-sm">
                        <i class="fas fa-list mr-1"></i>
                        <?php echo Yii::t('admin', 'Manage Sales'); ?>
                    </a>
                </div>
            </div>
            
            <?php echo CHtml::beginForm('', 'post', array('id' => 'sale-form')); ?>
            
            <div class="card-body">
                <!-- Customer Section -->
                <div class="card card-secondary">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-user mr-2"></i><?php echo Yii::t('admin', 'Customer'); ?></h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="customer_id"><?php echo Yii::t('admin', 'Select Customer'); ?> <span class="text-danger">*</span></label>
                                    <select name="Sale[customer_id]" id="customer_id" class="form-control" required>
                                        <option value="" data-email="" data-phone=""><?php echo Yii::t('admin', 'Select Customer'); ?></option>
                                        <?php foreach ($customers as $customer): ?>
                                        <option value="<?php echo $customer->id; ?>" 
                                                data-email="<?php echo CHtml::encode($customer->email); ?>"
                                                data-phone="<?php echo CHtml::encode($customer->phone); ?>">
                                            <?php echo CHtml::encode($customer->name); ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label><?php echo Yii::t('admin', 'Email'); ?>:</label>
                                    <p class="form-control-plaintext" id="customer-email"><em class="text-muted">-</em></p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label><?php echo Yii::t('admin', 'Phone'); ?>:</label>
                                    <p class="form-control-plaintext" id="customer-phone"><em class="text-muted">-</em></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <hr>
                
                <!-- Items Section -->
                <div class="card card-secondary">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-boxes mr-2"></i><?php echo Yii::t('admin', 'Items'); ?></h3>
                    </div>
                    <div class="card-body">
                        <div id="sale-items">
                            <div class="sale-item-row row mb-3" data-index="0">
                                <div class="col-md-4">
                                    <label><?php echo Yii::t('admin', 'Product'); ?> <span class="text-danger">*</span></label>
                                    <select name="SaleItems[0][stock_id]" class="form-control product-select" required>
                                        <option value=""><?php echo Yii::t('admin', 'Select Product'); ?></option>
                                        <?php foreach ($products as $product): ?>
                                        <option value="<?php echo $product->id; ?>" data-price="<?php echo $product->price; ?>" data-quantity="<?php echo $product->quantity; ?>">
                                            <?php echo CHtml::encode($product->name); ?> 
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label><?php echo Yii::t('admin', 'Quantity'); ?> <span class="text-danger">*</span></label>
                                    <input type="number" name="SaleItems[0][quantity]" class="form-control item-quantity" min="1" value="1" required>
                                </div>
                                <div class="col-md-2">
                                    <label><?php echo Yii::t('admin', 'Available'); ?></label>
                                    <p class="form-control-static available-qty">
                                        <span class="stock-total badge bg-secondary">-</span>
                                        <span class="stock-remaining text-muted small d-block mt-1"></span>
                                    </p>
                                </div>
                                <div class="col-md-2">
                                    <label><?php echo Yii::t('admin', 'Unit Price'); ?></label>
                                    <p class="form-control-static unit-price">$0.00</p>
                                </div>
                                <div class="col-md-2">
                                    <label><?php echo Yii::t('admin', 'Subtotal'); ?></label>
                                    <p class="form-control-static item-subtotal font-weight-bold">$0.00</p>
                                </div>
                                <div class="col-12 mt-2">
                                    <button type="button" class="btn btn-danger btn-sm remove-item" style="display:none;">
                                        <i class="fas fa-minus"></i> <?php echo Yii::t('admin', 'Remove'); ?>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <button type="button" class="btn btn-success btn-sm" id="add-item">
                                <i class="fas fa-plus"></i> <?php echo Yii::t('admin', 'Add Item'); ?>
                            </button>
                        </div>
                        
                        <hr>
                        
                        <!-- Total -->
                        <div class="row">
                            <div class="col-md-6 offset-md-6">
                                <table class="table table-bordered">
                                    <tr class="bg-light">
                                        <th class="text-right"><?php echo Yii::t('admin', 'Grand Total'); ?>:</th>
                                        <td class="text-right" style="width: 150px;">
                                            <strong class="text-primary" id="grand-total" style="font-size: 1.5rem;">$0.00</strong>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card-footer text-right">
                <a href="<?php echo $this->createUrl('index'); ?>" class="btn btn-secondary">
                    <i class="fas fa-times mr-1"></i> <?php echo Yii::t('admin', 'Cancel'); ?>
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-check mr-1"></i> <?php echo Yii::t('admin', 'Create Sale'); ?>
                </button>
            </div>
            
            <?php echo CHtml::endForm(); ?>
        </div>
    </div>
</div>

<!-- Item Row Template -->
<template id="item-row-template">
    <div class="sale-item-row row mb-3" data-index="__INDEX__">
        <div class="col-md-4">
            <label><?php echo Yii::t('admin', 'Product Id'); ?> <span class="text-danger">*</span></label>
            <select name="SaleItems[__INDEX__][stock_id]" class="form-control product-select" required>
                <option value=""><?php echo Yii::t('admin', 'Select Product'); ?></option>
                <?php foreach ($products as $product): ?>
                <option value="<?php echo $product->id; ?>" data-price="<?php echo $product->price; ?>" data-quantity="<?php echo $product->quantity; ?>">
                    <?php echo CHtml::encode($product->name); ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label><?php echo Yii::t('admin', 'Quantity'); ?> <span class="text-danger">*</span></label>
            <input type="number" name="SaleItems[__INDEX__][quantity]" class="form-control item-quantity" min="1" value="1" required>
        </div>
        <div class="col-md-2">
            <label><?php echo Yii::t('admin', 'Available'); ?></label>
            <p class="form-control-static available-qty">
                <span class="stock-total badge bg-secondary">-</span>
                <span class="stock-remaining text-muted small d-block mt-1"></span>
            </p>
        </div>
        <div class="col-md-2">
            <label><?php echo Yii::t('admin', 'Unit Price'); ?></label>
            <p class="form-control-static unit-price">$0.00</p>
        </div>
        <div class="col-md-2">
            <label><?php echo Yii::t('admin', 'Subtotal'); ?></label>
            <p class="form-control-static item-subtotal font-weight-bold">$0.00</p>
        </div>
        <div class="col-12 mt-2">
            <button type="button" class="btn btn-danger btn-sm remove-item">
                <i class="fas fa-minus"></i> <?php echo Yii::t('admin', 'Remove'); ?>
            </button>
        </div>
    </div>
</template>

<script>
// Wait for jQuery to be available
(function checkJQuery() {
    if (typeof jQuery === 'undefined') {
        setTimeout(checkJQuery, 50);
        return;
    }
    
    jQuery(document).ready(function($) {
        var itemIndex = 1;
        
        // Fetch customer details when selected - using data attributes (fast, no AJAX)
        $('#customer_id').on('change', function() {
            var $selected = $(this).find('option:selected');
            var email = $selected.data('email') || '';
            var phone = $selected.data('phone') || '';
            
            if (email || phone) {
                $('#customer-email').html('<span class="text-primary font-weight-bold">' + email + '</span>');
                $('#customer-phone').html('<span class="text-primary font-weight-bold">' + phone + '</span>');
            } else {
                $('#customer-email').html('<em class="text-muted">-</em>');
                $('#customer-phone').html('<em class="text-muted">-</em>');
            }
        });
    
    // Update item details when product selected
    $(document).on('change', '.product-select', function() {
        var $row = $(this).closest('.sale-item-row');
        var $selected = $(this).find('option:selected');
        var price = parseFloat($selected.data('price')) || 0;
        var available = parseInt($selected.data('quantity')) || 0;
        
        $row.find('.unit-price').text('$' + price.toFixed(2));
        $row.data('available', available);
        
        // Show available stock
        updateAvailabilityDisplay($row, available, 0);
        
        // Set max quantity and reset to 1
        $row.find('.item-quantity').attr('max', available).val(1);
        
        updateSubtotal($row);
        updateRemainingStock($row);
    });
    
    // Update remaining stock when quantity changes
    $(document).on('input change keyup', '.item-quantity', function() {
        var $row = $(this).closest('.sale-item-row');
        var $select = $row.find('.product-select');
        var available = parseInt($select.find('option:selected').data('quantity')) || 0;
        var val = parseInt($(this).val()) || 0;
        
        // Validate quantity
        if (val > available) {
            $(this).addClass('is-invalid');
            $row.find('.stock-remaining').html('<span class="text-danger"><i class="fas fa-exclamation-triangle"></i> Exceeds stock!</span>');
        } else if (val < 1) {
            $(this).addClass('is-invalid');
        } else {
            $(this).removeClass('is-invalid');
            updateRemainingStock($row);
        }
        
        updateSubtotal($row);
    });
    
    // Update remaining stock display
    function updateRemainingStock($row) {
        var $select = $row.find('.product-select');
        var available = parseInt($select.find('option:selected').data('quantity')) || 0;
        var qty = parseInt($row.find('.item-quantity').val()) || 0;
        var remaining = available - qty;
        
        if (remaining >= 0 && qty > 0) {
            var remainingClass = remaining <= 5 ? 'text-warning' : 'text-success';
            $row.find('.stock-remaining').html('<span class="' + remainingClass + '"><i class="fas fa-arrow-down"></i> After sale: ' + remaining + '</span>');
        } else if (remaining < 0) {
            $row.find('.stock-remaining').html('<span class="text-danger"><i class="fas fa-exclamation-triangle"></i> Exceeds stock!</span>');
        } else {
            $row.find('.stock-remaining').html('');
        }
    }
    
    // Update availability display
    function updateAvailabilityDisplay($row, available, used) {
        var $availableQty = $row.find('.available-qty');
        if (available > 0) {
            var badgeClass = available <= 10 ? 'bg-warning' : 'bg-success';
            $availableQty.find('.stock-total').attr('class', 'stock-total badge ' + badgeClass).text(available + ' in stock');
        } else {
            $availableQty.find('.stock-total').attr('class', 'stock-total badge bg-danger').text('Out of stock');
        }
    }
    
    // Update subtotal for a row
    function updateSubtotal($row) {
        var $select = $row.find('.product-select');
        var price = parseFloat($select.find('option:selected').data('price')) || 0;
        var quantity = parseInt($row.find('.item-quantity').val()) || 0;
        var subtotal = price * quantity;
        
        $row.find('.item-subtotal').text('$' + subtotal.toFixed(2));
        
        updateGrandTotal();
    }
    
    // Update grand total
    function updateGrandTotal() {
        var total = 0;
        $('.sale-item-row').each(function() {
            var $select = $(this).find('.product-select');
            var price = parseFloat($select.find('option:selected').data('price')) || 0;
            var quantity = parseInt($(this).find('.item-quantity').val()) || 0;
            total += price * quantity;
        });
        
        $('#grand-total').text('$' + total.toFixed(2));
    }
    
    // Add new item row
    $('#add-item').click(function() {
        var template = $('#item-row-template').html();
        var newRow = template.replace(/__INDEX__/g, itemIndex);
        $('#sale-items').append(newRow);
        itemIndex++;
        
        // Show remove buttons on all rows
        updateRemoveButtons();
    });
    
    // Remove item row
    $(document).on('click', '.remove-item', function() {
        $(this).closest('.sale-item-row').remove();
        updateRemoveButtons();
        updateGrandTotal();
    });
    
    // Update remove button visibility
    function updateRemoveButtons() {
        var $rows = $('.sale-item-row');
        if ($rows.length > 1) {
            $rows.find('.remove-item').show();
        } else {
            $rows.find('.remove-item').hide();
        }
    }
    
    // Form validation
    $('#sale-form').submit(function(e) {
        var hasItems = false;
        var hasError = false;
        
        $('.product-select').each(function() {
            if ($(this).val()) {
                hasItems = true;
                
                // Check stock availability
                var $row = $(this).closest('.sale-item-row');
                var available = parseInt($(this).find('option:selected').data('quantity')) || 0;
                var qty = parseInt($row.find('.item-quantity').val()) || 0;
                
                if (qty > available) {
                    hasError = true;
                    $row.find('.item-quantity').addClass('is-invalid');
                }
            }
        });
        
        if (!$('#customer_id').val()) {
            alert('<?php echo Yii::t('admin', 'Please select a customer.'); ?>');
            e.preventDefault();
            return false;
        }
        
        if (!hasItems) {
            alert('<?php echo Yii::t('admin', 'Please add at least one item.'); ?>');
            e.preventDefault();
            return false;
        }
        
        if (hasError) {
            alert('<?php echo Yii::t('admin', 'Quantity exceeds available stock for some items. Please adjust quantities.'); ?>');
            e.preventDefault();
            return false;
        }
        
        return true;
    });
    }); // End jQuery ready
})(); // End checkJQuery
</script>

<style>
.sale-item-row {
    padding: 15px;
    background-color: #f8f9fa;
    border-radius: 5px;
    margin-bottom: 10px;
}
.sale-item-row:nth-child(even) {
    background-color: #fff;
}
.form-control-static {
    padding-top: 8px;
    margin-bottom: 0;
}
.stock-remaining {
    font-size: 12px;
    margin-top: 5px;
}
.item-quantity.is-invalid {
    border-color: #dc3545;
    background-color: #fff5f5;
}
.available-qty .badge {
    font-size: 13px;
    padding: 5px 10px;
}
</style>

