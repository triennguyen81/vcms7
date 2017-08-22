{% if promotion.typeEntity.getType != constant("VSPromotionCouponCodeType::MULTI_CODE") %}
<script type="text/javascript">
$('#coupon-code-limit').change(function() {
    var $url = "{{ MODULE_URL }}changecouponcodelimit";
    $.post($url, { couponCodeId: $(this).data('coupon-code-id'), limit: $(this).val() })
    .done(function(data){
        if(data.status == false) notie.alert(3, data.message, 3);
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus, 3 );
    });
});
</script>
{% endif %}