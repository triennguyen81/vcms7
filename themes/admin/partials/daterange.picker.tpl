<!-- Datepicker -->
<style type="text/css">
.datepicker.dropdown-menu {
	z-index: 10002 !important;
}
</style>
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datepicker/bootstrap-datepicker.js"></script>
{% if LANG.getContentLanguage.getCode != 'en' %}
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datepicker/locales/bootstrap-datepicker.{{ LANG.getContentLanguage.getCode }}.js"></script>
{% endif %}
<script type="text/javascript">
function initDateRangePicker($container,$pickers) {
	$container.datepicker({
		inputs: $pickers,
		format: '{{ SETTING.s('datetime_forminput_format',"dd/mm/yyyy") }}',
		language: '{{ LANG.getContentLanguage.getCode }}',
		todayBtn: 'linked',
		clearBtn: true
	});
}

$(document).ready(function() {
	initDateRangePicker($('.picker-container'),$('.datepicker'));
})
</script>
