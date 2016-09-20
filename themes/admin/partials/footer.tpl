<!-- jQuery 2.1.4 -->
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/jQuery/jQuery-2.1.4.min.js"></script>
<!-- Bootstrap 3.3.5 -->
<script src="{{ VENDOR_THEME_URL }}AdminLTE/bootstrap/js/bootstrap.min.js"></script>
<!-- Select2 -->
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/select2/select2.full.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/select2/i18n/vi.js"></script>
<!-- SlimScroll -->
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/slimScroll/jquery.slimscroll.min.js"></script>
<!-- iCheck 1.0.1 -->
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/iCheck/icheck.min.js"></script>
<!-- FastClick -->
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/fastclick/fastclick.js"></script>
<!-- InputMask -->
<script src="{{ VENDOR_THEME_URL }}jquery.inputmask/dist/min/jquery.inputmask.bundle.min.js"></script>
<script type="text/javascript">
    $(document).ready(function(){
      $(":input").inputmask();
    });
</script>
<!-- JqueryValidation -->
<script src="{{ VENDOR_THEME_URL }}jquery-validation/dist/jquery.validate.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}jquery-validation/dist/additional-methods.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}jquery-validation/dist/localization/messages_vi.min.js"></script>
<!-- Sisyphus -->
<script src="{{ VENDOR_THEME_URL }}sisyphus/sisyphus.min.js"></script>
<!-- Sweetalert -->
<script src="{{ VENDOR_THEME_URL }}sweetalert/dist/sweetalert.min.js"></script>
<!-- Notie -->
<script src="{{ VENDOR_THEME_URL }}notie.js/notie.js"></script>
<!-- AdminLTE App -->
<script src="{{ VENDOR_THEME_URL }}AdminLTE/dist/js/app.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}blockui/jquery.blockUI.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}bootstrap3-lightbox/ekko-lightbox.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}venobox/venobox.min.js" type="text/javascript"></script>

<!-- Global js -->
<script type="text/javascript">
var admin_id = "{{ SESSION.get('admin_id') }}";

function initCheckAll(formId, chkAllId, chkItemClass) {
    var $objChkAll = $(chkAllId);
    var $objChkItems = $(formId + ' ' + chkItemClass);

    $objChkAll.on('ifChecked ifUnchecked', function(event) {
        if (event.type == 'ifChecked') {
            $objChkItems.iCheck('check');
        } else {
            $objChkItems.iCheck('uncheck');
        }
    });
}

function checkAll(name,id) {
    if(typeof name === 'undefined') name = 'chkAll';
    if(typeof id === 'undefined') id = 'chkId';

    var checkAll = $("input[name*='"+ name +"']");
    var checkboxes = $("input[name*='"+ id +"']");
    checkAll.on('ifChecked ifUnchecked', function(event) {
        if (event.type == 'ifChecked') {
            checkboxes.iCheck('check');
        } else {
            checkboxes.iCheck('uncheck');
        }
    });
}

function submitForm(frm, action, str) {
    var flag = 1;
    var upd = document.getElementById('selUpdate').value;
    if (upd == 'del' || upd == 'delAll') {
        if (confirm(str) == false) {
            flag = 0;
        }
    }
    if (flag == 1) {
        frm.action = action;
        frm.submit();
    }
}

function doUpdate(url) {
    var chk = document.getElementsByName('chkId[]');
    for (i = 0; i < chk.length; i++) {
        if (chk[i].checked == true) {
            submit_form(document.getElementById('frm'), url, msgDelete);
            return true;
        }
    }
}

function openPopup(url) {
    var w = 880;
    var h = 570;
    var l = Math.floor((screen.width - w) / 2);
    var t = Math.floor((screen.height - h) / 2);
    var win = window.open(url, 'ResponsiveFilemanager', "scrollbars=1,width=" + w + ",height=" + h + ",top=" + t + ",left=" + l);
}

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

$(document).ready(function() {
    $('[data-popup="vsbox"]').on('popup', function(e) {
        var windowHeight = $(window).height();

        $(this).venobox({
            frameheight: (windowHeight - 80) + 'px'
        });
    });
    $('[data-popup="vsbox"]').trigger('popup');
    /*var windowHeight = $(window).height();
	var vsbox = $('[data-popup="vsbox"]').venobox({
        frameheight: (windowHeight - 80) + 'px'
    });*/

	//iCheck for checkbox and radio inputs
    $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
        checkboxClass: 'icheckbox_minimal-blue',
        radioClass: 'iradio_minimal-blue'
    });

    $(".select2").select2({
        language: 'vi'
    });
});

$(document).delegate('*[data-toggle="lightbox"]', 'click', function(event) {
    event.preventDefault();
    $(this).ekkoLightbox();
});

/* Ctrl + Key Combination – Simple Jquery Plugin - http://www.gmarwaha.com/blog/2009/06/16/ctrl-key-combination-simple-jquery-plugin/ */
$.ctrl=function(t,e,n){$(document).keydown(function(o){return n||(n=[]),o.keyCode==t.charCodeAt(0)&&o.ctrlKey?(e.apply(this,n),!1):void 0})};

/* Click Ctrl + S in any element in any form and it'll submit that form */
$.ctrl('S', function() {
    var objFocus = $(':focus');
    objFocus.parents('form').submit();
});

// prevent Bootstrap from hijacking TinyMCE modal focus
$(document).on('focusin', function(e) {
    if ($(e.target).closest(".mce-window").length) {
        e.stopImmediatePropagation();
    }
});
</script>
{% include 'partials/adminmode.tpl' %}
