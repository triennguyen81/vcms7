{% include 'partials/slug.tpl' %}
<script type="text/javascript">
// Generate multiple times coupon code
$('#generate-btn').click(function() {
    var $url = "{{ MODULE_URL }}generateCouponCode";
    $.get($url, function(data) {
        $('#promotion-coupon-code').val(data[0]);
    });
});
$("#promotion-value-type").change(function(){
    if($(this).val()=={{ constant("VSPromotionValueType::FIXED") }}){
        $('#unit').html("{% lang promotion_value_type_fixed = 'đ' %}");
    }else{
        $('#unit').html("{% lang promotion_value_type_percent = '%' %}");
    }
});
$("#promotion-type").change(function(){
    if($(this).val()=={{ constant("VSPromotionType::USE_COIN") }}){
        $('#coupon-code-type').toggle(false);
        $('#coupon-code').toggle(false);
        $('#members-products').toggle(false);
    }else{
        $('#coupon-code-type').toggle(true);
        $('#coupon-code').toggle(true);
        $('#members-products').toggle(true);
    }
});
$("#promotion-coupon-code-type").change(function(){
    if($(this).val()=={{ constant("VSPromotionCouponCodeType::PUBLIC_CODE") }}){
        $('#member').toggle(false);
        $('#coupon-code-limit-container').toggle(true);
    }else{
        $('#member').toggle(true);
        $('#coupon-code-limit-container').toggle(false);
    }
});
</script>
