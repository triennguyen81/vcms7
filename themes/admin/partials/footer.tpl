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

function updateFileInfo(obj, key) {
    obj.next().remove();
    obj.parent().removeClass('has-success has-feedback').addClass('has-feedback')
    obj.after('<i class="fa fa-spinner fa-pulse form-control-feedback"></i>');

    var request = $.ajax({
        url: "{{ REQUEST.r }}file/UpdateInfo",
        method: "POST",
        data: {
            key : key,
            value : obj.val(),
            id : obj.attr('idata')
        }
    });

    request.done(function(data) {
        obj.parent().addClass('has-success');
        obj.next().removeClass('fa-spinner fa-pulse').addClass('fa-check');
    });

    request.fail(function( jqXHR, textStatus ) {
        obj.parent().addClass('has-error');
        obj.next().removeClass('fa-spinner fa-pulse').addClass('fa-close');
    });
}

$('body').on('blur', '.file_title', function() {
    updateFileInfo($(this), 'title');
});

$('body').on('blur', '.file_desc', function() {
    updateFileInfo($(this), 'desc');
});

$('body').on('blur', '.file_alt', function() {
    updateFileInfo($(this), 'alt');
});

$('body').on('blur', '.file_url', function() {
    updateFileInfo($(this), 'url');
});

$('body').on('blur', '.file_order', function() {
    updateFileInfo($(this), 'order');
});

$('body').on('change', '.file_representative', function() {
    blockPage();

    var dataId = $(this).val();

    var request = $.ajax({
        url: "{{ REQUEST.r }}file/ChangeRepresentative",
        method: "POST",
        data: { dataId : dataId }
    });

    request.done(function(data) {
        var msg = '';

        if (data == 'true') {
            msg = '{{ LANG.t(REQUEST.vs(0) ~ '_data_change_representative_sucess', 'Thay đổi file đại diện thành công') }}';
            notie.alert(1, msg, 3);
        } else {
            notie.alert(3,data,3);
        }
    });

    request.fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus, 3);
    });

    unBlockPage();

    $('.tr_representative').removeClass('tr_representative');
    $(this).parent().parent().parent().addClass('tr_representative');
});

$('body').on('click', '.delete_file_data', function() {
    blockPage();

    var id = $(this).attr('idata');
    if (id == '') {
        $(this).parents('tr').remove();
        unBlockPage();
        return;
    }

    var request = $.ajax({
        url: "{{ REQUEST.r }}file/deleteData",
        method: "POST",
        data: {
            id : $(this).attr('idata')
        }
    });

    request.done(function(data) {
        var msg = '';

        if (data == 'true') {
            msg = '{{ LANG.t(REQUEST.vs(0) ~ '_file_data_delete_sucess', 'Xóa file thành công') }}';
            notie.alert(1, msg, 3);
        } else {
            notie.alert(3,data,3);
        }
    });

    request.fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus, 3);
    });

    unBlockPage();
});

$(document).ready(function() {
	var vsbox = $('[data-popup="vsbox"]').venobox();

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

function showListFiles(listFileIds)
{
    var arrTmp = [];
    var objType = $('#file_data_object_type').val();
    var itemId = $('#file_data_item_id').val();

    for (i = 0; i < listFileIds.length; i++) {
        if (listFileIds[i].type == "checkbox") {
            arrTmp.push(listFileIds[i].value);
        }
    }

    var request = $.get(
        "{{ REQUEST.r }}file/getList",
        {
            listFileIds : arrTmp,
            objectType : objType,
            itemId : itemId
        }
    );

    request.done(function(data) {
        $('#list_files').html(data);
    });

    request.fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus, 3);
    });

    $('.vbox-close, .vbox-overlay').trigger('click');


}
</script>
{% if SESSION.get('admin_mode') == 'language' %}{% include 'partials/editable.tpl' %}{% endif %}
{% if ADMIN.mode == 'adminmenu' %}
<style type="text/css">
.method {
    padding: 10px;
}
</style>
<script type="text/javascript">
$('#menu-method').on('change',function() {
    var cUrl = '{{ REQUEST.vs() }}';
    var method = $(this).val();
    var url = '{{ BASE_URL }}{{ BASE_ADMIN }}?vs=adminmenu/changemethod&url='+cUrl+'&method='+method;
    $(location).attr('href', url);
});
</script>
    {% if SESSION.get('adminmenu_method') == 'drag' %}
        {% include 'Adminmenu/editsidebar_js.tpl' %}
    {% else %}
        {% include 'partials/editable.tpl' %}
    {% endif %}
{% endif %}
