<!-- Datepicker -->
<style type="text/css">
.date-picker.dropdown-menu {
	z-index: 10002 !important;
}
</style>
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datepicker/bootstrap-datepicker.js"></script>
{% if LANG.getContentLanguage.getCode != 'en' %}
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datepicker/locales/bootstrap-datepicker.{{ LANG.getContentLanguage.getCode }}.js"></script>
{% endif %}
<script>
function initDateRangePicker($container) {
	$container.each(function() {
		var $inputs = $(this).find('.daterange-picker');
		$(this).datepicker({
			inputs: $inputs,
			format: '{{ SETTING.s('datetime_forminput_format',"dd/mm/yyyy") }}',
			language: '{{ LANG.getContentLanguage.getCode }}',
			todayBtn: 'linked',
			clearBtn: true,
			autoApply: true
		});
	});
}

$(document).ready(function() {
	initDateRangePicker($('.picker-container'));
})
</script>
