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
            $('#onepay-promotion-id').hide();
            $('#coupon-code-type').hide();
            $('#coupon-code').hide();
            $('#members-products').show();
            $('#members').hide();
            $('#products').show();
            $('#coupon-code-limit-container').hide();
            $('.buying-quantity').show();
            //$("#promotion-value-type").children("option[value^=" + {{ constant("VSPromotionValueType::FIXED") }} + "]").show();

            if ($('#quantity-type').val() == {{ constant("VSPromotionQuantityType::EACH") }}) {
                $('#product-list .select').hide();
            } else {
                $('#product-list .select').show();
            }
        break;

        case '{{ constant("VSPromotionType::PRODUCT_GROUP") }}':
            $('#onepay-promotion-id').hide();
            $('#coupon-code-type').hide();
            $('#coupon-code').hide();
            $('#members-products').show();
            $('#members').hide();
            $('#products').show();
            $('#coupon-code-limit-container').hide();
            $('.buying-quantity').show();
            $('#buying-quantity').parent().hide();
            $('#product-list .quantity').show();
            $("#promotion-value-type").children("option[value^=" + {{ constant("VSPromotionValueType::FIXED") }} + "]").hide();

            if ($('#quantity-type').val() == {{ constant("VSPromotionQuantityType::EACH") }}) {
                $('#product-list .select').hide();
            } else {
                $('#product-list .select').show();
            }
        break;

        case '{{ constant("VSPromotionType::EARN_COIN") }}':
            $('#onepay-promotion-id').hide();
            $('#coupon-code-type').hide();
            $('#coupon-code').hide();
            $('#members-products').show();
            $('#members').hide();
            $('#products').show();
            $('#coupon-code-limit-container').hide();
            $('.buying-quantity').hide();
            $('#product-list .select,#product-list .quantity').hide();
            $("#promotion-value-type").children("option[value^=" + {{ constant("VSPromotionValueType::FIXED") }} + "]").show();
        break;

        case '{{ constant("VSPromotionType::USE_COIN") }}':
            $('#onepay-promotion-id').hide();
            $('#coupon-code-type').hide();
            $('#coupon-code').hide();
            $('#members-products').hide();
            $('#members').hide();
            $('#products').hide();
            $('#coupon-code-limit-container').hide();
            $('.buying-quantity').hide();
            $('#product-list .select,#product-list .quantity').hide();
            $("#promotion-value-type").children("option[value^=" + {{ constant("VSPromotionValueType::FIXED") }} + "]").show();

        break;

        case '{{ constant("VSPromotionType::ONEPAY") }}':
            $('#onepay-promotion-id').show();
            $('#coupon-code-type').hide();
            $('#coupon-code').hide();
            $('#members-products').show();
            $('#members').hide();
            $('#products').show();
            $('#coupon-code-limit-container').hide();
            $('.buying-quantity').hide();
            $('#product-list .select,#product-list .quantity').hide();
            $("#promotion-value-type").children("option[value^=" + {{ constant("VSPromotionValueType::FIXED") }} + "]").show();
        break;
        case '{{ constant("VSPromotionType::DISCOUNT") }}':
            $('#onepay-promotion-id').hide();
            $('#coupon-code-type').show();
            $('#coupon-code').show();
            $('#members-products').show();
            $('#members').show();
            $('#products').show();
            $('.buying-quantity').hide();
            $('#product-list .select,#product-list .quantity').hide();
            $("#promotion-value-type").children("option[value^=" + {{ constant("VSPromotionValueType::FIXED") }} + "]").show();
            //$('select').children('option[value="30"]').remove();
            $("#promotion-coupon-code-type").append('<option value="30">Thanh toán Onepay</option>');
            if($("#promotion-coupon-code-type").val()=={{ constant("VSPromotionCouponCodeType::PRIVATE_CODE") }}) {
                $('#members,#products,#promotion-coupon-code,#generate-btn,#generate-code-hb').show();
                $('#coupon-code-limit-container,#multi-code,#multi-code-hb').hide();
            } else {
                if ($("#promotion-coupon-code-type").val()=={{ constant("VSPromotionCouponCodeType::PUBLIC_MCODE") }}) {
                    $('#members,#multi-code,#multi-code-hb').hide();
                    $('#products,#coupon-code-limit-container,#promotion-coupon-code,#generate-btn,#generate-code-hb').show();
                } else {
                    $('#members,#products,#promotion-coupon-code,#generate-btn,#generate-code-hb').hide();
                    $('#coupon-code-limit-container,#multi-code,#multi-code-hb').show();
                    $("#promotion-value-type").val({{ constant("VSPromotionValueType::PERCENT") }});
                    $("#promotion-value-type").children("option[value^=" + {{ constant("VSPromotionValueType::FIXED") }} + "]").hide();
                    $('#unit').html("{% lang promotion_value_type_percent = '%' %}");
                }
            }
        break;
        default:
            $('#onepay-promotion-id').hide();
            $('#coupon-code-type').show();
            $('#coupon-code').show();
            $('#members-products').show();
            $('#members').show();
            $('#products').show();
            $('.buying-quantity').hide();
            $('#product-list .select,#product-list .quantity').hide();
            $("#promotion-value-type").children("option[value^=" + {{ constant("VSPromotionValueType::FIXED") }} + "]").show();
            $('#promotion-coupon-code-type').children('option[value="30"]').remove();

            if($("#promotion-coupon-code-type").val()=={{ constant("VSPromotionCouponCodeType::PRIVATE_CODE") }}) {
                $('#members,#products,#promotion-coupon-code,#generate-btn,#generate-code-hb').show();
                $('#coupon-code-limit-container,#multi-code,#multi-code-hb').hide();
            } else {
                if ($("#promotion-coupon-code-type").val()=={{ constant("VSPromotionCouponCodeType::PUBLIC_MCODE") }}) {
                    $('#members,#multi-code,#multi-code-hb').hide();
                    $('#products,#coupon-code-limit-container,#promotion-coupon-code,#generate-btn,#generate-code-hb').show();
                } else {
                    $('#members,#products,#promotion-coupon-code,#generate-btn,#generate-code-hb').hide();
                    $('#coupon-code-limit-container,#multi-code,#multi-code-hb').show();
                    $("#promotion-value-type").val({{ constant("VSPromotionValueType::PERCENT") }});
                    $("#promotion-value-type").children("option[value^=" + {{ constant("VSPromotionValueType::FIXED") }} + "]").hide();
                    $('#unit').html("{% lang promotion_value_type_percent = '%' %}");
                }
            }
        break;
    }
}

function initPromotionCouponCode(obj) {
    switch($(obj).val()){
        case '{{ constant("VSPromotionCouponCodeType::PRIVATE_CODE") }}':
            $('#members,#products,#promotion-coupon-code,#generate-btn,#generate-code-hb').show();
            $('#coupon-code-limit-container,#multi-code,#multi-code-hb').hide();
            $("#promotion-value-type").children("option[value^=" + {{ constant("VSPromotionValueType::FIXED") }} + "]").show();
        break;
        case '{{ constant("VSPromotionCouponCodeType::PUBLIC_MCODE") }}':
            $('#members,#multi-code,#multi-code-hb').hide();
            $('#products,#coupon-code-limit-container,#promotion-coupon-code,#generate-btn,#generate-code-hb').show();
            $("#promotion-value-type").children("option[value^=" + {{ constant("VSPromotionValueType::FIXED") }} + "]").show();
        break;
        case '{{ constant("VSPromotionCouponCodeType::MULTI_CODE") }}':
            $("#promotion-value-type").val({{ constant("VSPromotionValueType::PERCENT") }});
            $("#promotion-value-type").children("option[value^=" + {{ constant("VSPromotionValueType::FIXED") }} + "]").hide();
            $('#unit').html("{% lang promotion_value_type_percent = '%' %}");
            $('#members,#products,#promotion-coupon-code,#generate-btn,#generate-code-hb').hide();
            $('#coupon-code-limit-container,#multi-code,#multi-code-hb').show();
        break;
        case '{{ constant("VSPromotionCouponCodeType::ONEPAY_CODE") }}':
            $("#promotion-value-type").val({{ constant("VSPromotionValueType::PERCENT") }});
            $("#promotion-value-type").children("option[value^=" + {{ constant("VSPromotionValueType::FIXED") }} + "]").hide();
            $('#unit').html("{% lang promotion_value_type_percent = '%' %}");
            $('#members,#promotion-coupon-code,#generate-btn,#generate-code-hb').hide();
            $('#coupon-code-limit-container,#products,#multi-code,#multi-code-hb').show();

    }
}

function initQuantityType(obj) {
    if($(obj).val() == {{ constant("VSPromotionQuantityType::EACH") }}) {
        $('#product-list .select').hide();
    } else {
        $('#product-list .select').show();
    }
}

</script>
