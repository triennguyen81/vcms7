{% include 'Profile/form.modal.tpl' %}
{% include 'Profile/form.modal.js.tpl' %}
{# This file contain warehouse functions #}
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datepicker/bootstrap-datepicker.js"></script>
<script type="text/javascript">
$(".datepicker").datepicker({
    format: "{% lang datetime_format_display_date = 'dd/mm/yyyy' %}",
    endDate: 'now'
});
// Select2 remote search config for deliver
var $deliverSearchData = {
    container: $('.warehouse-deliver'),
    url: '{{ BASE_URL }}profile/suggest',
    language: {
        errorLoading: function() {
            return '{% lang warehouse_profile_search_not_found_message = 'Không tìm thấy thông tin người giao hàng. Bạn muốn thêm thông tin mới? <a class="create-profile-link" href="#" data-toggle="modal" data-target="#modal-product" data-callback="warehouseCreateProfile">bấm vào đây</a>.' %}';
        }
    }
}

$('body').on('click','.create-profile-link', function(){
    $('.warehouse-deliver').select2('close');
});

// Select2 remote search config for product
var $warehouseProductSearchData = {
    container: $('.warehouse-tracking'),
    url: '{{ BASE_URL }}product/suggest',
    language: {
        errorLoading: function() {
            return '{% lang warehouse_product_search_not_found_message = 'Không tìm thấy sản phẩm. Bạn muốn thêm sản phẩm mới, <a class="create-product-link" href="#" data-toggle="modal" data-target="#modal-product" data-callback="warehouseCreateProduct">bấm vào đây</a>.' %}';
        }
    }
}

$('body').on('click','.create-product-link', function(){
    $('.warehouse-tracking').select2('close');
});

// Select2 remote search config for product unit
var $warehouseUnitSearchData = {
    container: $('.warehouse-tracking-unit'),
    url: '{{ BASE_URL }}product/suggest/unit',
    tags: true,
    tokenSeparators: [';']
}
// Apply select2 remote search
$(document).ready(function(){
    $vsAdmin.selectSearch($deliverSearchData);
    $vsAdmin.selectSearch($warehouseProductSearchData);
    $vsAdmin.selectSearch($warehouseUnitSearchData);
});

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
         $vsAdmin.selectSearch({
             container: $selectProduct,
             url: '{{ BASE_URL }}product/suggest'
         });
         $vsAdmin.selectSearch({
             container: $selectUnit,
             url: '{{ BASE_URL }}product/suggest/unit',
             tags: true,
             tokenSeparators: [';']
         });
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
    $('#modal-product').modal('hide');
    $('#frm-product').trigger('reset');
}
</script>
