<!-- jQuery 3.1.1 -->
<script src="{{ VENDOR_THEME_URL }}jquery/jquery-3.1.1.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/jQueryUI/jquery-ui.min.js"></script>
<!-- Bootstrap 3.3.6 -->
<script src="{{ VENDOR_THEME_URL }}bootstrap/js/bootstrap.min.js"></script>
<!-- Select2 4.0.3 -->
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/select2/select2.full.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/select2/i18n/vi.js"></script>
<!-- SlimScroll 1.3.8 -->
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/slimScroll/jquery.slimscroll.min.js"></script>
<!-- iCheck 1.0.1 -->
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/iCheck/icheck.min.js"></script>
<!-- FastClick -->
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/fastclick/fastclick.js"></script>
<!-- JqueryValidation 1.15.1 -->
<script src="{{ VENDOR_THEME_URL }}jquery-validation/dist/jquery.validate.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}jquery-validation/dist/additional-methods.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}jquery-validation/dist/localization/messages_vi.min.js"></script>
<!-- Sisyphus 1.1.3 -->
<script src="{{ VENDOR_THEME_URL }}sisyphus/sisyphus.min.js"></script>
<!-- Sweetalert 1.1.3 -->
<script src="{{ VENDOR_THEME_URL }}sweetalert/dist/sweetalert.min.js"></script>
<!-- Notie -->
<script src="{{ VENDOR_THEME_URL }}notie.js/notie.js"></script>
<!-- AdminLTE App -->
<script src="{{ VENDOR_THEME_URL }}AdminLTE/dist/js/app.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}blockui/jquery.blockUI.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}bootstrap3-lightbox/ekko-lightbox.min.js"></script>
<!-- Venobox 1.6.0 -->
<script src="{{ VENDOR_THEME_URL }}venobox/venobox.min.js" type="text/javascript"></script>
<script src="{{ GLOBAL_ASSETS_URL }}js/vs.system.js" type="text/javascript"></script>
<script src="{{ GLOBAL_ASSETS_URL }}js/vs.string.js" type="text/javascript"></script>
<script src="{{ ADMIN_THEME_URL }}assets/js/vsmain.js" type="text/javascript"></script>
{% include 'partials/rte.tpl' %}
<!-- Global js -->

<script>
var $baseURL = '{{ BASE_URL }}';
var $moduleURL = '{{ MODULE_URL }}';
var $languageCode = '{{ LANG.getLanguage.getCode }}';
// Define some global language
var $language = {
    errorHeader: '{% lang error_header = 'Có lỗi xảy ra' %}'
};

$(document).ready(function(){
    if(!$vsSystem.isDefined(localStorage.adminSkin)) {
        localStorage.adminSkin = '{{ ADMIN.getSkin }}';
        if($vsSystem.isEmpty(localStorage.adminSkin)) {
            localStorage.adminSkin = 'blue';
        }
    }

    $('.vs-skin').click(function() {
        var $name = $(this).data('skin');
        $vsAdmin.post($baseURL+'admin/changeskin', {
            data: { name: $name },
            success: function($response){
                $('body').removeClass('skin-'+localStorage.adminSkin);//+$from);
                $('body').addClass('skin-'+$name);
                localStorage.adminSkin = $name;
            },
            fail: function($response) {
                notie.alert(3, $response.message, 3);
            }
        });
    });
});

$vsAdmin.toggleStatus({
    selector: '.vs-status',
    enabledText: '{% lang global_btn_status_enabled = 'Đang ở trạng thái vô hiệu hóa, bấm vào đây để KÍCH HOẠT' %}',
    disabledText: '{% lang global_btn_status_disabled = 'Đang ở trạng thái kích hoạt, bấm vào đây để VÔ HIỆU HOÁ' %}'
});
// Activate menu
$vsAdmin.autoActivateMenu();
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

function blockPage($msg = '<h1>{{ LANG.t("global_block_page_msg", "Processing...") }}</h1>')
{
    $.blockUI({
        message: $msg,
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

function initVSBox() {
    var windowHeight = $(window).height();
    var vsbox = $('.vs-box').venobox({
        frameheight: (windowHeight - 80) + 'px',
        cb_pre_open: function($obj) {
            var $paramURL = '';
            if($vsSystem.isDefined($obj.data('callback'))) {
                $paramURL = $vsSystem.call($obj.data('callback'), $obj);
                if(false == $paramURL) return false;
            }

            var $url = '';
            if(!$vsSystem.isEmpty($obj.data('url'))) $url = $obj.data('url');
            else $url = $obj.attr('href');

            if(!$vsSystem.isEmpty($obj.data('target'))) $url += '&target='+$obj.data('target');

            $url += $paramURL;
            $obj.attr('href', $url);

            return true;
        }
    });
}

$(document).ready(function() {
    initVSBox();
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
