<!-- Datepicker -->
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datepicker/bootstrap-datepicker.js"></script>
<script>
{% set langCode = Lang.getContentLanguage.getCode %}
$(document).ready(function() {
    $('.date-picker').datepicker({
        format: "{{ SETTING.s('global_datepicker_format_' ~ langCode, 'dd/mm/yyyy') }}"
	});
});
</script>
