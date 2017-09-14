{# GENERAL INCLUDING #}
{% include 'partials/ajax.modal.tpl' %}
{% include 'File/Input/container.js.tpl' %}
{% include 'partials/daterange.picker.tpl' %}
{% include 'partials/time.picker.tpl' %}
{% include 'partials/confirm.tpl' %}
<script src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js" type="text/javascript"></script>
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}autonumeric/autoNumeric-min.js"></script>
{# List products javascript #}
{% set productContainerId = "product-list" %}
{% include 'Product/list.products.js.tpl' %}
{# List user javascript #}
{% set userContainerId = "user-list" %}
{% include 'User/list.users.js.tpl' %}
<script type="text/javascript">
// autoNumeric with defaults
$('.vsnumber').autoNumeric('init');

$vsAdmin.initCheckAll('#form_multi_update_coupon_code', '#chkAllCodes', '.chkCode');

$("#sticker").sticky({
    topSpacing: 60,
    zIndex: 999
});
// Trigger form submit
$('#frm-promotion').submit(function(e){
    // Reset the vsnumber input mask
    $('.vsnumber').each(function(){
        $(this).val($(this).autoNumeric('get'));
    });
});
// Handle event for when clicking remove product
$('#product-list').on('click','.remove-product',function(){
    var $productItem = $(this).parents('.product-item');
    {% if promotion.getId %}
    var $url = "{{ MODULE_URL }}remove/product";
    var $productId = $(this).data('id');
    var $promotionId = {{ promotion.getId }};
    $.post($url, { itemId: $productId, promotionId: $promotionId })
    .done(function(data){
        if(data.status == false) notie.alert(3, data.message, 3);
        else $productItem.remove();
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
    {% else %} $productItem.remove();
    {% endif %}
});
// Handle event when clicking remove user
$('#user-list').on('click','.remove-user',function(){
    var $userItem = $(this).parents('.user-item');
    {% if promotion.getId %}
    var $url = "{{ MODULE_URL }}remove/user";
    var $userId = $(this).data('id');
    var $promotionId = {{ promotion.getId }};
    $.post($url, { itemId: $userId, promotionId: $promotionId })
    .done(function(data){
        if(data.status == false) notie.alert(3, data.message, 3);
        else $userItem.remove();
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus, 3 );
    });
    {% else %} $userItem.remove();
    {% endif %}
});

// Generate multiple times coupon code
$('#generate-btn').click(function() {
    var $url = "{{ MODULE_URL }}generateCouponCode";
    $.get($url, function(data) {
        $('#promotion-coupon-code').val(data[0]);
    });
});

function initPromotion() {
    if (($("#promotion-type").val() != {{ constant("VSPromotionType::QUANTITY") }} && 
    $("#promotion-type").val() != {{ constant("VSPromotionType::PRODUCT_GROUP") }}) || 
        $('#quantity-type').val() == {{ constant("VSPromotionQuantityType::EACH") }}) {
        $('#product-list .select').toggle(false);
    }

    if ($("#promotion-type").val() != {{ constant("VSPromotionType::PRODUCT_GROUP") }}) {
        $('#product-list .quantity').toggle(false);
    }
}
</script>
{# end GENERAL INCLUDING #}
