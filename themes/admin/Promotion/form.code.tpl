<div class="input-group">
	<input id="coupon_code" type="text" name="coupon_code" class="form-control" value="{{ couponCode.getCode }}" />
	<span class="input-group-btn">
		<button id="btn_save_folder" class="btn btn-primary
		" type="submit" title="{{ LANG.t('global_save', 'Lưu') }}">{{ LANG.t('global_save', 'Lưu') }}</button>
	</span>
</div>

<script type="text/javascript">
$(document).ready(function() {
	$('#coupon_code').focus();

	$('#btn_save_folder').click(function(event) {
		var coupon_code = $('#coupon_code');
		var code = coupon_code.val();

        if (code == '') {
			alert('{{ LANG.t("promotion_coupon_code_empty", "Bạn chưa tạo mã khuyến mãi") }}');
			coupon_code.focus();
			return false;
		}

        var request = $.ajax({
            url: "{{ MODULE_URL }}saveCouponCode",
            // method: "POST",
            data: {
            	code : code,
            	id : {{ couponCode.getId }}
            }
        });

        request.done(function(msg) {
            notie.alert(1, msg, 3);
            location.reload();
        });

        request.fail(function( jqXHR, textStatus ) {
            notie.alert(3, "Request failed: " + textStatus, 3);
            location.reload();
        });
	});
});
</script>