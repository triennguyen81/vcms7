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
var rteExternalFileManagerPath = "{{ BASE_URL }}uploads/filemanager/";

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
	$('[data-popup="vsbox"]').venobox();

	//iCheck for checkbox and radio inputs
    $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
        checkboxClass: 'icheckbox_minimal-blue',
        radioClass: 'iradio_minimal-blue'
    });

    $(".select2").select2();
});

$(document).delegate('*[data-toggle="lightbox"]', 'click', function(event) {
    event.preventDefault();
    $(this).ekkoLightbox();
});

/*$(document).delegate('*[data-popup="vsbox"]', 'click', function(event) {
    event.preventDefault();
    $(this).venobox();
});*/
</script>
{% if ADMIN.mode == 'adminmenu '%}
<script type="text/javascript">
// Drag & drop
var options = {
    placeholderClass: 'menu-item-placeholder',
    hintClass: 'menu-item-hint',
    hintWrapperClass: 'menu-hint-wrapper',
    // onChange: function( cEl )
    // {
    //     var menuitems = $('#menu-items').sortableListsToArray();
    //     var menuitem;
    //     var url = "{{ MODULE_URL }}move";
    //     menuitems.forEach(function(entry) {
    //         if(entry.id==cEl.attr("id")) {
    //             menuitem = entry;
    //             return;
    //         }
    //     });
    //     $.post( url, { item_id: menuitem.id, parent_id: menuitem.parentId,order: menuitem.order }, function() {
    //       var msg = '{{ LANG.t('menu_move_success',"Vị trí mới đã được lưu") }}';
    //       notie.alert(1,msg,3);
    //     }).fail(function(jqXHR, textStatus) {
    //         notie.alert(3, "Request failed: " + textStatus,3 );
    //     });
    // },
    opener: {
        active: true,
        as: 'html',  // if as is not set plugin uses background image
        close: '<i class="fa fa-minus-circle text-red"></i>',  // or 'fa-minus c3',  // or './imgs/Remove2.png',
        open: '<i class="fa fa-plus-circle text-light-blue"></i>',  // or 'fa-plus',  // or'./imgs/Add2.png',
        openerClass: 'menu-opener'
    },
    ignoreClass: 'clickable'
};
$('#sidebar-menu').sortableLists( options );
</script>
{% endif %}
