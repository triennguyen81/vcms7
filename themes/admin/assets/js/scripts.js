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

function submit_form(frm, action, str) {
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

function open_popup(url) {
    var w = 880;
    var h = 570;
    var l = Math.floor((screen.width - w) / 2);
    var t = Math.floor((screen.height - h) / 2);
    var win = window.open(url, 'ResponsiveFilemanager', "scrollbars=1,width=" + w + ",height=" + h + ",top=" + t + ",left=" + l);
}
