<script type="text/javascript">
var objType = $('#file_data_object_type').val();
var itemId = $('#file_data_item_id').val();
var settingGroup = $('#file_data_setting_group').val();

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

function updateFileInfo(obj, key) {
    if (itemId == '') {
        return;
    }

    obj.next().remove();
    obj.parent().removeClass('has-success has-feedback').addClass('has-feedback')
    obj.after('<i class="fa fa-spinner fa-pulse form-control-feedback"></i>');

    var request = $.ajax({
        url: "{{ REQUEST.r }}file/UpdateData",
        method: "POST",
        data: {
            key : key,
            value : obj.val(),
            id : obj.attr('idata'),
            objectType : objType,
            itemId : itemId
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

function updateRepresentative(obj)
{
    blockPage();

    var dataId = obj.val();
    var isAjax = obj.attr('data-ajax');

    if (itemId != '' && isAjax != '') {
        var request = $.ajax({
            url: "{{ REQUEST.r }}file/ChangeRepresentative",
            method: "POST",
            data: {
                dataId : dataId,
                objectType : objType,
                itemId : itemId
            }
        });

        request.done(function(data) {
            var msg = '';

            if (data == 'true') {
                msg = '{% lang noedit file_data_change_representative_success = "Thay đổi file đại diện thành công" %}';
                notie.alert(1, msg, 3);
            } else {
                notie.alert(3,data,3);
            }
        });

        request.fail(function( jqXHR, textStatus ) {
            notie.alert(3, "Request failed: " + textStatus, 3);
        });
    }

    unBlockPage();

    $('.file_representative').removeClass('file_representative');
    obj.parents('.thumbnail').addClass('file_representative');
}

/*$('body').on('change', '.rdo_representative', function() {
    blockPage();

    var dataId = $(this).val();

    if (itemId != '') {
        var request = $.ajax({
            url: "{{ REQUEST.r }}file/ChangeRepresentative",
            method: "POST",
            data: {
                dataId : dataId,
                objectType : objType,
                itemId : itemId
            }
        });

        request.done(function(data) {
            var msg = '';

            if (data == 'true') {
                msg = '{% lang noedit file_data_change_representative_success = "Thay đổi file đại diện thành công" %}';
                notie.alert(1, msg, 3);
            } else {
                notie.alert(3,data,3);
            }
        });

        request.fail(function( jqXHR, textStatus ) {
            notie.alert(3, "Request failed: " + textStatus, 3);
        });
    }

    unBlockPage();

    $('.file_representative').removeClass('file_representative');
    $(this).parent().parent().parent().addClass('file_representative');
});*/

$('body').on('click', '.delete_file_data', function() {
    blockPage();

    var obj = $(this);
    var id = obj.attr('idata');
    var isAjax = obj.attr('data-ajax');

    if (itemId == '' || isAjax == '') {
        obj.parents('.thumbnail').remove();
        unBlockPage();
        return;
    }

    var request = $.ajax({
        url: "{{ REQUEST.r }}file/deleteData",
        method: "POST",
        data: {
            id : id,
            objectType : objType,
            itemId : itemId
        }
    });

    request.done(function(data) {
        if (data == 'true') {
            obj.parents('.thumbnail').remove();
            var msg = '{% lang file_data_delete_sucess = "Xóa file thành công" %}';
            notie.alert(1, msg, 3);

            // Reload page when delete all file
            if (!$('#list_files .thumbnail').length) {
                location.reload();
            }
        } else {
            notie.alert(3, data, 3);
        }
    });

    request.fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus, 3);
    });

    unBlockPage();
});

function showListFiles(listFileIds)
{
    var arrTmp = [];

    for (i = 0; i < listFileIds.length; i++) {
        if (listFileIds[i].type == "checkbox" || listFileIds[i].type == "radio") {
            arrTmp.push(listFileIds[i].value);
        }
    }

    var request = $.get(
        "{{ REQUEST.r }}file/getList",
        {
            listFileIds : arrTmp,
            objectType : objType,
            itemId : itemId,
            settingGroup: settingGroup
        }
    );

    request.done(function(data) {
        $('#list_files').html(data);
        //iCheck for checkbox and radio inputs
        $('#list_files .rdo_representative').iCheck({
            checkboxClass: 'icheckbox_square-blue',
            radioClass: 'iradio_square-blue'
        }).on('ifChecked', function(event){
            updateRepresentative($(this));
        });
    });

    request.fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus, 3);
    });

    $('.vbox-close, .vbox-overlay').trigger('click');
}

$(document).ready(function(){
    //iCheck for checkbox and radio inputs
    $('#list_files .rdo_representative').iCheck({
        checkboxClass: 'icheckbox_square-blue',
        radioClass: 'iradio_square-blue'
    }).on('ifChecked', function(event) {
        updateRepresentative($(this));
    });
});
</script>
