<!-- Datepicker -->
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datepicker/bootstrap-datepicker.js"></script>
<script type="text/javascript">
{% set langCode = Lang.getContentLanguage.getCode %}
jQuery(function ($) {
    $(document).ready(function() {
        $(".datepicker").datepicker({
            format: "{{ SETTING.s('global_datepicker_format_' ~ langCode, 'dd/mm/yyyy') }}"
		});
    })
});
</script>
