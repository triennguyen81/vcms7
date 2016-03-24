<!-- Datepicker -->
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datepicker/bootstrap-datepicker.js"></script>
<script type="text/javascript">
jQuery(function ($) {
    $(document).ready(function() {
        $("#datepicker").datepicker({
            inputs: $('.datepicker')
        });
    })
});
</script>
