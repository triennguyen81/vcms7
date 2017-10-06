<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datepicker/bootstrap-datepicker.js"></script>
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}autonumeric/autoNumeric-min.js"></script>
<script type="text/javascript">
$(".datepicker").datepicker({
    format: "{% lang datetime_format_display_date = 'dd/mm/yyyy' %}",
    endDate: 'now'
});
// Select2 remote search config for product
var $productIgnoreIds = '';
var $posProductSearchData = {
    container: $('.pos-sale-product'),
    url: '{{ BASE_URL }}product/suggest',
    ignoreIds: function() {
        return $productIgnoreIds;
    },
    language: {
        errorLoading: function() {
            return '{% lang pos_sale_product_search_not_found_message = 'Không tìm thấy sản phẩm.' %}'
        },
        selectedMessage: function() {
            return '{% lang pos_sale_product_suggestion_seleted = 'Sản phẩm mà bạn nhập đã được thêm trước đây. Vui lòng kiểm tra danh sách đã nhập.' %}';
        }
    }
}
// Apply select2 remote search
$(document).ready(function(){
    $vsAdmin.selectSearch($posProductSearchData);
});
// Initialize for auto numeric
$('#pos-sale-total').autoNumeric('init', { aSign: '$ ' });
// This button created when called .warehouse-tracking-btn-add.
$('body').on('click','.pos-sale-product-btn-delete', function(){
     var $row = $(this).parents('tr');
     $row.remove();
     $vsAdmin.resetNumber('.pos-sale-product-no');
});
// Process when click add button for new warehouse tracking product
$('body').on('click','.btn-pos-sale-product-add',function(){
     var $differ = $.Deferred();
     var $selector = $(this);
     var $selectProduct = null;

     $differ.done(function(){
         var $row = $selector.parents('tr');
         var $newRow = $row.clone();
         // Make select function for select product
         $newRow.find('.pos-sale-product').each(function(){
             var $select = $(this).clone();
             $select.removeClass('select2-hidden-accessible');
             $select.attr('aria-hidden',false);
             $(this).parent().html($select);
             $selectProduct = $select;
         });
         $selector.parents('tbody').append($newRow);
         $newRow.find('.pos-sale-product-quantity').val(1);
         $newRow.find('.pos-sale-product-price').text('');
         $newRow.find('.pos-sale-hidden-product-price').val(0);
         $newRow.find('.pos-sale-product-unit').text('');
         $newRow.find('.pos-sale-product-total').text('');
         $newRow.find('.pos-sale-hidden-product-total').val(0);
     }).done(function(){
         $vsAdmin.selectSearch({
             container: $selectProduct,
             url: '{{ BASE_URL }}product/suggest'
         });
     });

     $differ.resolve();
     // Change plus button to delete button
     $(this).replaceWith($('<button title="{% lang pos_btn_delete_product_title = 'Xoá sản phẩm này' %}" type="button" class="pos-sale-product-btn-delete btn btn-danger"><i class="fa fa-close"></i></button>'));
     $vsAdmin.resetNumber('.pos-sale-product-no');
 });
// Process call when product quantity changed
var resetTotal = function() {
    var $total = 0;
    $('.pos-sale-hidden-product-total').each(function() {
        $total += parseFloat($(this).val());
    });
    $('#pos-sale-total').autoNumeric('set', $total);
}

$('body').on('change','.pos-sale-product-quantity', function(){
    var $quantity = $(this).val();
    var $row = $(this).parents('tr');
    var $price = $row.find('.pos-sale-hidden-product-price').val();
    var $subTotal = $price*$quantity;
    $row.find('.pos-sale-product-total').autoNumeric('set', $subTotal);
    $row.find('.pos-sale-hidden-product-total').val($subTotal);

    resetTotal();
});

// Process call when product changed on sale record
$('body').on('change','.pos-sale-product', function() {
    var $productId = $(this).val();
    var $url = '{{ BASE_URL }}product/product';
    var $input = $(this);

    $vsAdmin.post($url, {
        data: {
            product_id: $productId
        },
        success: function($response) {
            var $product = $response.product;
            var $row = $input.parents('tr');
            $row.find('.pos-sale-product-quantity').val(1);
            if(!$vsSystem.isEmpty($product.unit)) $row.find('.pos-sale-product-unit').text($product.unit.title);
            // Price
            $row.find('.pos-sale-product-price')
            .text($product.price).autoNumeric('init', { aSign: '$ ' });
            $row.find('.pos-sale-hidden-product-price').val($product.price);
            // Total
            $row.find('.pos-sale-product-total')
            .text($product.price).autoNumeric('init', { aSign: '$ ' });
            $row.find('.pos-sale-hidden-product-total').val($product.price);
            resetTotal();
        },
        fail: function($response) {
            var $message = $('<span class="text-red"/>');
            $message.text($response.message);
            $input.parent('td:nth-child(2)').append($message);
        }
    });
});
</script>
