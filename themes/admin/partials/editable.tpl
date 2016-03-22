<!-- x-editable -->
<script src="{{ VENDOR_THEME_URL }}x-editable/dist/bootstrap3-editable/js/bootstrap-editable.min.js"></script>
<script type="text/javascript">
	jQuery(function ($) {
		$(document).ready(function() {
			$('.editableText').editable({
	            success: function(response, newValue) {
					notie.alert(3,response.msg,3);
	                if(response.status == 'error') {
						notie.alert(3,response.msg,3);
					}
	            }
	        });
		});
	});
</script>
