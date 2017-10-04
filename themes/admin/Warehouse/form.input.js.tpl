{# This file contain warehouse functions #}
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datepicker/bootstrap-datepicker.js"></script>
<script type="text/javascript">
$(".datepicker").datepicker({
    format: "{% lang datetime_format_display_date = 'dd/mm/yyyy' %}",
    endDate: 'now'
});
// Select2 remote search config for product
// For product tracking in warehouse no need ignore ids
var $warehouseProductSearchData = {
    container: $('.warehouse-tracking'),
    url: '{{ BASE_URL }}product/suggest',
    language: {
        errorLoading: function() {
            return '{% lang warehouse_product_search_not_found_message = 'Không tìm thấy nguyên vật liệu. Bạn muốn thêm nguyên vật liệu mới, <a class="warehouse-create-product-link" href="#">bấm vào đây</a>.' %}';
        }
    }
}

$('body').on('click','.warehouse-create-product-link', function(){
    $('.warehouse-tracking').select2('close');
    $('.warehouse-product-btn-create').trigger('click');
});

// Select2 remote search config for product unit
var $warehouseUnitSearchData = {
    container: $('.warehouse-tracking-unit'),
    url: '{{ BASE_URL }}product/suggest/unit',
    tags: true
}
// Apply select2 remote search
$(document).ready(function(){
    $vsAdmin.selectSearch($warehouseProductSearchData);
    $vsAdmin.selectSearch($warehouseUnitSearchData);
});
// Auto add product name
var initProductName = function() {
    var $searchValue = $('.select2-search__field').val();
    $('#frm-product #product-title').val($searchValue).trigger('change');
}
// Process call when delete a tracking product in warehouse
var deleteWarehouseTracking = function($data) {
    $vsAdmin.post($data.url, {
        data: {
            tracking_id: $data.id
        },
        success: function($response) {
            var $row = $data.object.parents('tr');
            $row.remove();
            $vsAdmin.resetNumber('.warehouse-tracking-no');
            $result = true;
        },
        fail: function($response) {
            var $message = $('<span class="text-red"/>');
            $message.text($response.message);
            $input.parent('td:nth-child(2)').append($message);
        }
    });
};
// Callback function after creating deliver profile
var warehouseCreateProfile = function(data) {
    var $profile = data.profile;
    $('.warehouse-deliver').select2({ data: [{ id: $profile.id, text: $profile.first_name + ' ' + $profile.last_name }] });
    $('.warehouse-deliver').val($profile.id).trigger('change');

    $('#modal-profile').modal('hide');
    $('#frm-profile').trigger('reset');
}
// Process when click delete not tracked product
// This button created when called .warehouse-tracking-btn-add.
$('body').on('click','.btn-warehouse-tracking-delete', function(){
     var $row = $(this).parents('tr');
     $row.remove();
     $vsAdmin.resetNumber('.warehouse-tracking-no');
});
// Process when click add button for new warehouse tracking product
$('body').on('click','.warehouse-tracking-btn-add',function(){
     var $differ = $.Deferred();
     var $selector = $(this);
     var $selectProduct = null;
     var $selectUnit = null;

     $differ.done(function(){
         var $row = $selector.parents('tr');
         var $newRow = $row.clone();
         // Make select function for select product
         $newRow.find('.warehouse-tracking').each(function(){
             var $select = $(this).clone();
             $select.removeClass('select2-hidden-accessible');
             $select.attr('aria-hidden',false);
             $(this).parent().html($select);
             $selectProduct = $select;
             $selectProduct.attr('data-product-id','');
         });
         $selector.parents('tbody').append($newRow);
         // Make select function for select group
         $newRow.find('.warehouse-tracking-unit').each(function(){
             var $select = $(this).clone();
             $select.removeClass('select2-hidden-accessible');
             $select.attr('aria-hidden',false);
             $(this).parent().html($select);
             $selectUnit = $select;
         });
         $newRow.find('input').val('');
         $selector.parents('tbody').append($newRow);
     }).done(function(){
         $warehouseProductSearchData.container = $selectProduct;
         $warehouseUnitSearchData.container = $selectUnit;

         $vsAdmin.selectSearch($warehouseProductSearchData);
         $vsAdmin.selectSearch($warehouseUnitSearchData);
     });

     $differ.resolve();

     // Change plus button to delete button
     $(this).replaceWith($('<button title="{% lang pos_btn_delete_product_title = 'Xoá sản phẩm này' %}" type="button" class="btn-warehouse-tracking-delete btn btn-danger"><i class="fa fa-close"></i></button>'));
     $vsAdmin.resetNumber('.warehouse-tracking-no');
 });
// Process call when product changed on warehouse tracking record
$('body').on('change','.warehouse-tracking', function() {
    var $productId = $(this).val();
    var $url = '{{ BASE_URL }}product/productunit';
    var $input = $(this);

    $vsAdmin.post($url, {
        data: {
            product_id: $productId
        },
        success: function($response) {
            $input.parents('tr').find('.warehouse-tracking-unit').each(function(){
                var $unit = $response.unit;
                // Getting current select2 data
                var $selectData = $(this).select2('data');
                // Push more data
                $selectData.push({ id: $unit.id, text: $unit.title });
                // Reset data with new option
                $(this).select2("data", $selectData, true);
                // Append new option
                $(this).append('<option value='+$unit.id+'>'+$unit.title+'</option>');
                $(this).val($response.unit.id).trigger('change');
            });
        },
        fail: function($response) {
            var $message = $('<span class="text-red"/>');
            $message.text($response.message);
            $input.parent('td:nth-child(2)').append($message);
        }
    });
});
// Callback function when warehouse create new product for tracking
var warehouseCreateProduct = function(data) {
    var $product = data.product;
    // Get last tracking
    $lastSelect = $('.warehouse-tracking').last();
    if($lastSelect.val() == '') {
        // If last tracking does not added any product, append option
        $lastSelect.select2({ data: [{ id: $product.id, text: $product.title }] });
        $lastSelect.val($product.id).trigger('change');
    }
    else {
        // Otherwise, add new row
        $('.warehouse-tracking-btn-add').trigger('click');
        $lastSelect = $('.warehouse-tracking').last();
        $lastSelect.select2({ data: [{ id: $product.id, text: $product.title }] });
        $lastSelect.val($product.id).trigger('change');
    }
    // Hide modal and reset form after finished
    $('#modal-warehouse-product').modal('hide');
    $('#frm-warehouse-product').trigger('reset');
}
</script>
