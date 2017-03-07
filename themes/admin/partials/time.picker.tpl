<style type="text/css">
.timepicker.dropdown-menu {
	z-index: 10002 !important;
}
</style>
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/timepicker/bootstrap-timepicker.min.js"></script>
<script type="text/javascript">
jQuery(function ($) {
    $(document).ready(function() {
		$(".timepicker").timepicker({
			showMeridian: false
		});
	});
});
</script>
