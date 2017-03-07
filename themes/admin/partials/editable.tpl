<!-- x-editable 1.5.1 -->
<script src="{{ VENDOR_THEME_URL }}x-editable/dist/bootstrap3-editable/js/bootstrap-editable.min.js"></script>
<script type="text/javascript">
	jQuery(function ($) {
		$(document).ready(function() {
			$('.editable-text').editable({
				display: function(value, response) {
					return false;
				},
	            success: function(response) {
	                if(response.status == false) {
						return response.message;
					}
					$(this).html(response.value);
	            }
	        });
		});
	});
</script>
