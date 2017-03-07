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
jQuery(function ($) {
    $(document).ready(function() {
        $(".picker-container").datepicker({
            inputs: $('.datepicker'),
			format: '{{ SETTING.s('datetime_forminput_format',"dd/mm/yyyy") }}',
			language: '{{ LANG.getContentLanguage.getCode }}',
			todayBtn: 'linked',
    		clearBtn: true
        });
    })
});
</script>
