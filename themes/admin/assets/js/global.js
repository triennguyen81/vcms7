function confirmDelete(msg, url) {
    swal({
        title: msg,
        type: "warning",
        showCancelButton: true,
        confirmButtonColor: "#DD6B55",
        confirmButtonText: "Yes",
        cancelButtonText: "No",
        closeOnConfirm: false
    }, function() {
        document.location = url;
    });
}

function checkAll() {
    var checkAll = $("input[name*='chkAll']");
    var checkboxes = $("input[name*='chkId']");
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

jQuery(function ($) {
    tinymce.init({
        selector: 'textarea.vcms_tinymce',
        height: '500',
        plugins: [
            'advlist autolink link image lists charmap print preview hr anchor pagebreak',
            'searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking',
            'save table contextmenu directionality emoticons template paste textcolor responsivefilemanager'
        ],
        toolbar: 'styleselect | fontselect | fontsizeselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent code | responsivefilemanager link unlink image media | print preview fullpage | forecolor backcolor',
        toolbar_items_size: 'small',
        image_advtab: true,
        external_filemanager_path: external_filemanager_path,
        filemanager_access_key: "LTT2y7K8eDg0Xsh",
        filemanager_title: 'Upload',
        relative_urls: false,
        convert_urls : false,
        image_dimensions: true,
    });
    //iCheck for checkbox and radio inputs
    $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
        checkboxClass: 'icheckbox_minimal-blue',
        radioClass: 'iradio_minimal-blue'
    });
    $(".select2").select2();
});
