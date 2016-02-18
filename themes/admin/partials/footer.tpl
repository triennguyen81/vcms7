<!-- jQuery 2.1.4 -->
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/jQuery/jQuery-2.1.4.min.js"></script>
<!-- Bootstrap 3.3.5 -->
<script src="{{ VENDOR_THEME_URL }}AdminLTE/bootstrap/js/bootstrap.min.js"></script>
<!-- Select2 -->
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/select2/select2.full.min.js"></script>
<!-- SlimScroll -->
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/slimScroll/jquery.slimscroll.min.js"></script>
<!-- iCheck 1.0.1 -->
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/iCheck/icheck.min.js"></script>
<!-- FastClick -->
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/fastclick/fastclick.js"></script>
<!-- InputMask -->
<script src="{{ VENDOR_THEME_URL }}jquery.inputmask/dist/min/jquery.inputmask.bundle.min.js"></script>
<!-- JqueryValidation -->
<script src="{{ VENDOR_THEME_URL }}jquery-validation/dist/jquery.validate.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}jquery-validation/dist/additional-methods.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}jquery-validation/dist/localization/messages_vi.min.js"></script>
<!-- Sisyphus -->
<script src="{{ VENDOR_THEME_URL }}sisyphus/sisyphus.min.js"></script>
<!-- Sweetalert -->
<script src="{{ VENDOR_THEME_URL }}sweetalert/dist/sweetalert.min.js"></script>
<!-- Sweetalert -->
<script src="{{ VENDOR_THEME_URL }}notie.js/notie.js"></script>
<!-- Scripts -->
<script src="{{ ADMIN_THEME_URL }}assets/js/global.js"></script>
<!-- AdminLTE App -->
<script src="{{ VENDOR_THEME_URL }}AdminLTE/dist/js/app.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}blockui/jquery.blockUI.min.js"></script>
<script>
$(function() {
    //iCheck for checkbox and radio inputs
    $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
        checkboxClass: 'icheckbox_minimal-blue',
        radioClass: 'iradio_minimal-blue'
    });
    $(".select2").select2();
    jQuery(function ($) {
    	$(document).ready(function() {
    	});
    });
});

function blockPage()
{
	$.blockUI({
        message: '<h1>{{ LANG.t("global_block_page_msg", "Processing...") }}</h1>',
        baseZ: 999999,
        css: {
            paddingBottom: '15px'
        }
    });
}

function unBlockPage()
{
	$.unblockUI();
}
</script>
