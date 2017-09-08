<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datepicker/bootstrap-datepicker.js"></script>
<script type="text/javascript">
$(".datepicker").datepicker({
    format: "{% lang datetime_format_display_date = 'dd/mm/yyyy' %}",
    endDate: 'now'
});

// Select2 remote search config for product
var $warehouseProductSearchData = {
    container: $('.warehouse-tracking'),
    url: '{{ BASE_URL }}product/suggest',
}
// Select2 remote search config for product unit
var $warehouseUnitSearchData = {
    container: $('.warehouse-tracking-unit'),
    url: '{{ BASE_URL }}product/suggest/unit',
    tags: true,
    tokenSeparators: [';']
}
// Apply select2 remote search
$(document).ready(function(){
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
</script>
