{% include 'partials/slug.tpl' %}
<script type="text/javascript">
$("#promotion-value-type").change(function(){
    if($(this).val()=={{ constant("VSPromotionValueType::FIXED") }}){
        $('#unit').html("{% lang promotion_value_type_fixed = 'đ' %}");
    }else{
        $('#unit').html("{% lang promotion_value_type_percent = '%' %}");
    }
});
$("#promotion-type").change(function(){
    switch($(this).val()) {
        case '{{ constant("VSPromotionType::QUANTITY") }}':
            $('#coupon-code-type').toggle(false);
            $('#coupon-code').toggle(false);
            $('#members-products').toggle(true);
            $('#members').toggle(false);
            $('#products').toggle(true);
            $('#coupon-code-limit-container').toggle(false);
            $('.buying-quantity').toggle(true);
        break;

        case '{{ constant("VSPromotionType::EARN_COIN") }}':
            $('#coupon-code-type').toggle(false);
            $('#coupon-code').toggle(false);
            $('#members-products').toggle(true);
            $('#members').toggle(false);
            $('#products').toggle(true);
            $('#coupon-code-limit-container').toggle(false);
            $('.buying-quantity').toggle(false);
        break;

        case '{{ constant("VSPromotionType::USE_COIN") }}':
            $('#coupon-code-type').toggle(false);
            $('#coupon-code').toggle(false);
            $('#members-products').toggle(false);
            $('#members').toggle(false);
            $('#products').toggle(false);
            $('#coupon-code-limit-container').toggle(false);
            $('.buying-quantity').toggle(false);
        break;

        default:
            $('#coupon-code-type').toggle(true);
            $('#coupon-code').toggle(true);
            $('#members-products').toggle(true);
            $('#members').toggle(true);
            $('#products').toggle(true);
            $('.buying-quantity').toggle(false);

            if($("#promotion-coupon-code-type").val()=={{ constant("VSPromotionCouponCodeType::PRIVATE_CODE") }}) {
                $('#members,#promotion-coupon-code,#generate-btn').toggle(true);
                $('#coupon-code-limit-container,#multi-code').toggle(false);
            } else {
                if ($("#promotion-coupon-code-type").val()=={{ constant("VSPromotionCouponCodeType::PUBLIC_CODE") }}) {
                    $('#members,#multi-code').toggle(false);
                    $('#coupon-code-limit-container,#promotion-coupon-code,#generate-btn').toggle(true);
                } else {
                    $('#members,#promotion-coupon-code,#generate-btn').toggle(false);
                    $('#coupon-code-limit-container,#multi-code').toggle(true);
                }
            }
        break;
    }
});
$("#promotion-coupon-code-type").change(function(){
    if($(this).val()=={{ constant("VSPromotionCouponCodeType::PRIVATE_CODE") }}) {
        $('#members,#promotion-coupon-code,#generate-btn').toggle(true);
        $('#coupon-code-limit-container,#multi-code').toggle(false);
    } else {
        if ($(this).val()=={{ constant("VSPromotionCouponCodeType::PUBLIC_CODE") }}) {
            $('#members,#multi-code').toggle(false);
            $('#coupon-code-limit-container,#promotion-coupon-code,#generate-btn').toggle(true);
        } else {
            $('#members,#promotion-coupon-code,#generate-btn').toggle(false);
            $('#coupon-code-limit-container,#multi-code').toggle(true);
        }
    }
});
</script>
