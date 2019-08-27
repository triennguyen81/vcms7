{% include 'partials/slug.tpl' %}
<script>
initPromotionValueType('#promotion-value-type');
initPromotionType('#promotion-type');
initPromotionCouponCode('#promotion-coupon-code-type');
initQuantityType('#quantity-type');

$("#promotion-value-type").change(function(){
    initPromotionValueType(this);
});

$("#promotion-type").change(function(){
    initPromotionType(this);
});

$("#promotion-coupon-code-type").change(function(){
    initPromotionCouponCode(this);
});

$('#quantity-type').change(function() {
    initQuantityType(this);
});

function initPromotionValueType(obj) {
    if($(obj).val() == {{ constant("VSPromotionValueType::FIXED") }}){
        $('#unit').html("{% lang promotion_value_type_fixed = 'đ' %}");
    } else {
        $('#unit').html("{% lang promotion_value_type_percent = '%' %}");
    }
}

function initPromotionType(obj) {
    switch($(obj).val()) {
        case '{{ constant("VSPromotionType::QUANTITY") }}':
            $('#coupon-code-type').toggle(false);
            $('#coupon-code').toggle(false);
            $('#members-products').toggle(true);
            $('#members').toggle(false);
            $('#products').toggle(true);
            $('#coupon-code-limit-container').toggle(false);
            $('.buying-quantity').toggle(true);
            //$("#promotion-value-type").children("option[value^=" + {{ constant("VSPromotionValueType::FIXED") }} + "]").toggle(true);

            if ($('#quantity-type').val() == {{ constant("VSPromotionQuantityType::EACH") }}) {
                $('#product-list .select').toggle(false);
            } else {
                $('#product-list .select').toggle(true);
            }
        break;

        case '{{ constant("VSPromotionType::PRODUCT_GROUP") }}':
            $('#coupon-code-type').toggle(false);
            $('#coupon-code').toggle(false);
            $('#members-products').toggle(true);
            $('#members').toggle(false);
            $('#products').toggle(true);
            $('#coupon-code-limit-container').toggle(false);
            $('.buying-quantity').toggle(true);
            $('#buying-quantity').parent().toggle(false);
            $('#product-list .quantity').toggle(true);
            $("#promotion-value-type").children("option[value^=" + {{ constant("VSPromotionValueType::FIXED") }} + "]").toggle(false);

            if ($('#quantity-type').val() == {{ constant("VSPromotionQuantityType::EACH") }}) {
                $('#product-list .select').toggle(false);
            } else {
                $('#product-list .select').toggle(true);
            }
        break;

        case '{{ constant("VSPromotionType::EARN_COIN") }}':
            $('#coupon-code-type').toggle(false);
            $('#coupon-code').toggle(false);
            $('#members-products').toggle(true);
            $('#members').toggle(false);
            $('#products').toggle(true);
            $('#coupon-code-limit-container').toggle(false);
            $('.buying-quantity').toggle(false);
            $('#product-list .select,#product-list .quantity').toggle(false);
            $("#promotion-value-type").children("option[value^=" + {{ constant("VSPromotionValueType::FIXED") }} + "]").toggle(true);
        break;

        case '{{ constant("VSPromotionType::USE_COIN") }}':
            $('#coupon-code-type').toggle(false);
            $('#coupon-code').toggle(false);
            $('#members-products').toggle(false);
            $('#members').toggle(false);
            $('#products').toggle(false);
            $('#coupon-code-limit-container').toggle(false);
            $('.buying-quantity').toggle(false);
            $('#product-list .select,#product-list .quantity').toggle(false);
            $("#promotion-value-type").children("option[value^=" + {{ constant("VSPromotionValueType::FIXED") }} + "]").toggle(true);

        break;

        case '{{ constant("VSPromotionType::ONEPAY") }}':
            $('#coupon-code-type').toggle(false);
            $('#coupon-code').toggle(false);
            $('#members-products').toggle(true);
            $('#members').toggle(false);
            $('#products').toggle(true);
            $('#coupon-code-limit-container').toggle(false);
            $('.buying-quantity').toggle(false);
            $('#product-list .select,#product-list .quantity').toggle(false);
            $("#promotion-value-type").children("option[value^=" + {{ constant("VSPromotionValueType::FIXED") }} + "]").toggle(true);
        break;
        case '{{ constant("VSPromotionType::DISCOUNT") }}':
            $('#coupon-code-type').toggle(true);
            $('#coupon-code').toggle(true);
            $('#members-products').toggle(true);
            $('#members').toggle(true);
            $('#products').toggle(true);
            $('.buying-quantity').toggle(false);
            $('#product-list .select,#product-list .quantity').toggle(false);
            $("#promotion-value-type").children("option[value^=" + {{ constant("VSPromotionValueType::FIXED") }} + "]").toggle(true);
            //$('select').children('option[value="30"]').remove();
            $("#promotion-coupon-code-type").append('<option value="30">Thanh toán Onepay</option>');
            if($("#promotion-coupon-code-type").val()=={{ constant("VSPromotionCouponCodeType::PRIVATE_CODE") }}) {
                $('#members,#products,#promotion-coupon-code,#generate-btn,#generate-code-hb').toggle(true);
                $('#coupon-code-limit-container,#multi-code,#multi-code-hb').toggle(false);
            } else {
                if ($("#promotion-coupon-code-type").val()=={{ constant("VSPromotionCouponCodeType::PUBLIC_MCODE") }}) {
                    $('#members,#multi-code,#multi-code-hb').toggle(false);
                    $('#products,#coupon-code-limit-container,#promotion-coupon-code,#generate-btn,#generate-code-hb').toggle(true);
                } else {
                    $('#members,#products,#promotion-coupon-code,#generate-btn,#generate-code-hb').toggle(false);
                    $('#coupon-code-limit-container,#multi-code,#multi-code-hb').toggle(true);
                    $("#promotion-value-type").val({{ constant("VSPromotionValueType::PERCENT") }});
                    $("#promotion-value-type").children("option[value^=" + {{ constant("VSPromotionValueType::FIXED") }} + "]").toggle(false);
                    $('#unit').html("{% lang promotion_value_type_percent = '%' %}");
                }
            }
        break;
        default:
            $('#coupon-code-type').toggle(true);
            $('#coupon-code').toggle(true);
            $('#members-products').toggle(true);
            $('#members').toggle(true);
            $('#products').toggle(true);
            $('.buying-quantity').toggle(false);
            $('#product-list .select,#product-list .quantity').toggle(false);
            $("#promotion-value-type").children("option[value^=" + {{ constant("VSPromotionValueType::FIXED") }} + "]").toggle(true);
            $('#promotion-coupon-code-type').children('option[value="30"]').remove();

            if($("#promotion-coupon-code-type").val()=={{ constant("VSPromotionCouponCodeType::PRIVATE_CODE") }}) {
                $('#members,#products,#promotion-coupon-code,#generate-btn,#generate-code-hb').toggle(true);
                $('#coupon-code-limit-container,#multi-code,#multi-code-hb').toggle(false);
            } else {
                if ($("#promotion-coupon-code-type").val()=={{ constant("VSPromotionCouponCodeType::PUBLIC_MCODE") }}) {
                    $('#members,#multi-code,#multi-code-hb').toggle(false);
                    $('#products,#coupon-code-limit-container,#promotion-coupon-code,#generate-btn,#generate-code-hb').toggle(true);
                } else {
                    $('#members,#products,#promotion-coupon-code,#generate-btn,#generate-code-hb').toggle(false);
                    $('#coupon-code-limit-container,#multi-code,#multi-code-hb').toggle(true);
                    $("#promotion-value-type").val({{ constant("VSPromotionValueType::PERCENT") }});
                    $("#promotion-value-type").children("option[value^=" + {{ constant("VSPromotionValueType::FIXED") }} + "]").toggle(false);
                    $('#unit').html("{% lang promotion_value_type_percent = '%' %}");
                }
            }
        break;
    }
}

function initPromotionCouponCode(obj) {
    switch($(obj).val()){
        case '{{ constant("VSPromotionCouponCodeType::PRIVATE_CODE") }}':
            $('#members,#products,#promotion-coupon-code,#generate-btn,#generate-code-hb').toggle(true);
            $('#coupon-code-limit-container,#multi-code,#multi-code-hb').toggle(false);
            $("#promotion-value-type").children("option[value^=" + {{ constant("VSPromotionValueType::FIXED") }} + "]").toggle(true);
        break;
        case '{{ constant("VSPromotionCouponCodeType::PUBLIC_MCODE") }}':
            $('#members,#multi-code,#multi-code-hb').toggle(false);
            $('#products,#coupon-code-limit-container,#promotion-coupon-code,#generate-btn,#generate-code-hb').toggle(true);
            $("#promotion-value-type").children("option[value^=" + {{ constant("VSPromotionValueType::FIXED") }} + "]").toggle(true);
        break;
        case '{{ constant("VSPromotionCouponCodeType::MULTI_CODE") }}':
            $("#promotion-value-type").val({{ constant("VSPromotionValueType::PERCENT") }});
            $("#promotion-value-type").children("option[value^=" + {{ constant("VSPromotionValueType::FIXED") }} + "]").toggle(false);
            $('#unit').html("{% lang promotion_value_type_percent = '%' %}");
            $('#members,#products,#promotion-coupon-code,#generate-btn,#generate-code-hb').toggle(false);
            $('#coupon-code-limit-container,#multi-code,#multi-code-hb').toggle(true);
        break;
        case '{{ constant("VSPromotionCouponCodeType::ONEPAY_CODE") }}':
            $("#promotion-value-type").val({{ constant("VSPromotionValueType::PERCENT") }});
            $("#promotion-value-type").children("option[value^=" + {{ constant("VSPromotionValueType::FIXED") }} + "]").toggle(false);
            $('#unit').html("{% lang promotion_value_type_percent = '%' %}");
            $('#members,#promotion-coupon-code,#generate-btn,#generate-code-hb').toggle(false);
            $('#coupon-code-limit-container,#products,#multi-code,#multi-code-hb').toggle(true);

    }
}

function initQuantityType(obj) {
    if($(obj).val() == {{ constant("VSPromotionQuantityType::EACH") }}) {
        $('#product-list .select').toggle(false);
    } else {
        $('#product-list .select').toggle(true);
    }
}

</script>
