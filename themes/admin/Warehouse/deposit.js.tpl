<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datepicker/bootstrap-datepicker.js"></script>
<script type="text/javascript">
$(".datepicker").datepicker({
    format: "{{ SETTING.s('global_datepicker_format_' ~ langCode, 'dd/mm/yyyy') }}"
});

var $deliverSearchData = {
    container: $('.deliver'),
    url: '{{ BASE_URL }}profile/suggest',
}

var $warehouseSearchData = {
    container: $('.warehouse-product'),
    url: '{{ BASE_URL }}product/suggest',
}

var $warehouseUnitSearchData = {
    container: $('.warehouse-product-unit'),
    url: '{{ BASE_URL }}product/suggest/unit',
    tags: true,
    tokenSeparators: [';']
}

$(document).ready(function(){
    $vsAdmin.selectSearch($deliverSearchData);
    $vsAdmin.selectSearch($warehouseSearchData);
    $vsAdmin.selectSearch($warehouseUnitSearchData);
});
/**
 * Profile functions
 */
 var warehouseCreateProfile = function(data) {
     var $profile = data.profile;
     $('.deliver').select2({ data: [{ id: $profile.id, text: $profile.first_name + ' ' + $profile.last_name }] });
     $('.deliver').val($profile.id).trigger('change');

     $('#modal-profile').modal('hide');
     $('#frm-profile').trigger('reset');
 }
/**
 * Product target functions
 */
$('body').on('change','.warehouse-product', function() {
    var $productId = $(this).val();
    var $url = '{{ BASE_URL }}product/productunit';
    var $input = $(this);

    $.post($url, { product_id: $productId })
    .done(function(data) {
        if(false == data.status) {
            var $message = $('<span class="text-red"/>');
            $message.text(data.message);
            $input.parent('td:nth-child(2)').append($message);
        }
        else {
            $input.parents('tr').find('.warehouse-product-unit').each(function(){
                // Getting current select2 data
                var $selectData = $(this).select2('data');
                // Push more data
                $selectData.push({id:data.unit.id,text:data.unit.title});
                // Reset data with new option
                $(this).select2("data", $selectData, true);
                $(this).val(data.unit.id).trigger('change');
            });
        }
    })
    .fail(function( jqXHR, textStatus ) {
        var $message = $('<span class="text-red"/>');
        $message.text(textStatus);
        $input.parent('td:nth-child(2)').append($message);
    });
});

$('body').on('click','.btn-delete-empty-row', function(){
     var $row = $(this).parents('tr');

     $row.remove();
     $vsAdmin.resetNumber('.warehouse-no');
});

$('body').on('click','.btn-row-add',function(){
     var $differ = $.Deferred();
     var $selector = $(this);
     var $selectProduct = null;
     var $selectUnit = null;

     $differ.done(function(){
         var $row = $selector.parents('tr');
         var $newRow = $row.clone();
         // Make select function for select product
         $newRow.find('.warehouse-product').each(function(){
             var $select = $(this).clone();
             $select.removeClass('select2-hidden-accessible');
             $select.attr('aria-hidden',false);
             $(this).parent().html($select);
             $selectProduct = $select;
             $selectProduct.attr('data-product-id','');
         });
         $selector.parents('tbody').append($newRow);
         // Make select function for select group
         $newRow.find('.warehouse-product-unit').each(function(){
             var $select = $(this).clone();
             $select.removeClass('select2-hidden-accessible');
             $select.attr('aria-hidden',false);
             $(this).parent().html($select);
             $selectUnit = $select;
         });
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
     $(this).replaceWith($('<button title="{% lang pos_btn_delete_row_title = 'Xoá hạng mục sản phẩm này' %}" type="button" class="btn-delete-empty-row btn btn-danger"><i class="fa fa-close"></i></button>'));
     $vsAdmin.resetNumber('.warehouse-no');
 });

 var warehouseCreateProduct = function(data) {
     var $product = data.product;
     $lastSelect = $('.warehouse-product').last();
     if($lastSelect.val() == '') {
         $lastSelect.select2({ data: [{ id: $product.id, text: $product.title }] });
         $lastSelect.val($product.id).trigger('change');
     }
     else {
         $('.btn-product-add').trigger('click');
         $lastSelect = $('.warehouse-product').last();
         $lastSelect.select2({ data: [{ id: $product.id, text: $product.title }] });
         $lastSelect.val($product.id).trigger('change');
     }

     $('#modal-product').modal('hide');
     $('#frm-product').trigger('reset');
 }
</script>
