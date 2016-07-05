<!-- Datepicker -->
<style type="text/css">
.datepicker.dropdown-menu {
	z-index: 10002 !important;
}
</style>
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datepicker/bootstrap-datepicker.js"></script>
<script type="text/javascript">
jQuery(function ($) {
    $(document).ready(function() {
        $("#datepicker").datepicker({
            inputs: $('.datepicker'),
			format: '{{ SETTING.s('datetime_forminput_format',"dd/mm/yyyy") }}'
        });
    })
});
</script>
