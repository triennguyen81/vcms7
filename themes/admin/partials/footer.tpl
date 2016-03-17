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
<!-- x-editable -->
<script src="{{ VENDOR_THEME_URL }}x-editable/dist/bootstrap3-editable/js/bootstrap-editable.min.js"></script>
<!-- Notie -->
<script src="{{ VENDOR_THEME_URL }}notie.js/notie.js"></script>
<!-- AdminLTE App -->
<script src="{{ VENDOR_THEME_URL }}AdminLTE/dist/js/app.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}blockui/jquery.blockUI.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}bootstrap3-lightbox/ekko-lightbox.min.js"></script>
<!-- Global js -->
{% include 'partials/global_js.tpl' %}
<script type="text/javascript">
	var admin_id = "{{ SESSION.get('admin_id') }}";
	var rteExternalFileManagerPath = "{{ BASE_URL }}uploads/filemanager/";
</script>
