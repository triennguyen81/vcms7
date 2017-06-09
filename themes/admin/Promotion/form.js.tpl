{# GENERAL INCLUDING #}
{% include 'partials/ajax.modal.tpl' %}
{% include 'partials/filer.tpl' %}
{% include 'partials/daterange.picker.tpl' %}
{% include 'partials/time.picker.tpl' %}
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
    {% if promotion.couponCode.getId %}
    var $url = "{{ MODULE_URL }}remove/couponcode/product";
    var $productId = $(this).data('id');
    var $couponCodeId = {{ promotion.couponCode.getId }};
    $.get($url, { itemId: $productId, couponCodeId: $couponCodeId })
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
    {% if promotion.couponCode.getId %}
    var $url = "{{ MODULE_URL }}remove/couponcode/user";
    var $userId = $(this).data('id');
    var $couponCodeId = {{ promotion.couponCode.getId }};
    $.get($url, { itemId: $userId, couponCodeId: $couponCodeId })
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
</script>
{# end GENERAL INCLUDING #}
