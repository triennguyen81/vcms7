<script type="text/javascript">
$('body').on('change', '.file_title', function() {
    updateFileInfo($(this), 'title');
});

$('body').on('change', '.file_desc', function() {
    updateFileInfo($(this), 'desc');
});

$('body').on('change', '.file_alt', function() {
    updateFileInfo($(this), 'alt');
});

$('body').on('change', '.file_url', function() {
    updateFileInfo($(this), 'url');
});

$('body').on('change', '.file_order', function() {
    updateFileInfo($(this), 'order');
});

function updateFileInfo(obj, key) {
    var itemId = obj.attr('data-item');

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
            id : obj.attr('data-file'),
            objectType : obj.attr('data-object'),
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

function removeRepresentative(obj)
{
    blockPage();

    var dataId = obj.val();
    var isAjax = obj.attr('data-ajax');
    var itemId = obj.attr('data-item');
    var object = obj.attr('data-object');

    if (itemId != '' && isAjax != '') {
        var request = $.ajax({
            url: "{{ REQUEST.r }}file/RemoveRepresentative",
            method: "POST",
            data: {
                dataId : dataId,
                objectType : object,
                itemId : itemId
            }
        });

        request.done(function(data) {
            data = JSON.parse(data);

            if (data['error_msg'] == '') {
                if (data['success_msg'] != '') {
                    notie.alert(1, data['success_msg'], 3);
                }
            } else {
                notie.alert(3, data['error_msg'], 3);
            }
        });

        request.fail(function( jqXHR, textStatus ) {
            notie.alert(3, "Request failed: " + textStatus, 3);
        });
    }

    unBlockPage();

    $('#list_files_' + object + ' .file_representative').removeClass('file_representative');
    obj.parents('.thumbnail').addClass('file_representative');
}

function updateRepresentative(obj)
{
    blockPage();

    var dataId = obj.val();
    var isAjax = obj.attr('data-ajax');
    var itemId = obj.attr('data-item');
    var object = obj.attr('data-object');

    if (itemId != '' && isAjax != '') {
        var request = $.ajax({
            url: "{{ REQUEST.r }}file/ChangeRepresentative",
            method: "POST",
            data: {
                dataId : dataId,
                objectType : object,
                itemId : itemId
            }
        });

        request.done(function(data) {
            data = JSON.parse(data);

            if (data['error_msg'] == '') {
                if (data['success_msg'] != '') {
                    notie.alert(1, data['success_msg'], 3);
                }
            } else {
                notie.alert(3, data['error_msg'], 3);
            }
        });

        request.fail(function( jqXHR, textStatus ) {
            notie.alert(3, "Request failed: " + textStatus, 3);
        });
    }

    unBlockPage();

    $('#list_files_' + object + ' .file_representative').removeClass('file_representative');
    obj.parents('.thumbnail').addClass('file_representative');
}

$('body').on('click', '.delete_file_data', function() {
    blockPage();

    var obj = $(this);
    var id = obj.attr('data-file');
    var isAjax = obj.attr('data-ajax');
    var itemId = obj.attr('data-item');
    var object = obj.attr('data-object');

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
            objectType : object,
            itemId : itemId
        }
    });

    request.done(function(data) {
        if (data.error_msg == '') {
            if (data.success_msg != '') {
                obj.parents('.thumbnail').remove();
                notie.alert(1, data.success_msg, 3);
                // Reload page when delete all file
                if (!$('#list_files_' + object + ' .thumbnail').length) {
                    location.reload();
                }
            }
        } else {
            notie.alert(3, data.error_msg, 3);
        }
    });

    request.fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus, 3);
    });

    unBlockPage();
});

function showListFiles(listFileIds, object, item, setting, type, responsive)
{
    var arrTmp = [];

    for (i = 0; i < listFileIds.length; i++) {
        if (listFileIds[i].type == "checkbox" || listFileIds[i].type == "radio") {
            arrTmp.push(listFileIds[i].value);
        }
    }

    if (arrTmp.length > 0) {
        var request = $.get(
            "{{ REQUEST.r }}file/getList",
            {
                listFileIds : arrTmp,
                objectType : object,
                itemId : item,
                settingGroup: setting,
                fileType: type,
                showFileResponsive: responsive
            }
        );

        request.done(function(data) {
            data = JSON.parse(data);

            if (data['error_msg'] == '') {
                if (data['success_msg'] != '') {
                    notie.alert(1, data['success_msg'], 3);
                }

                $('#list_files_' + object).html(data['data_return']);
            } else {
                notie.alert(3, data['error_msg'], 3);
            }

            //iCheck for checkbox and radio inputs
            $('#list_files_' + object + ' .rdo_representative').iCheck({
                checkboxClass: 'icheckbox_square-blue',
                radioClass: 'iradio_square-blue'
            }).on('ifChecked', function(event){
                updateRepresentative($(this));
            });
            $('body').on('ifClicked','#list_files_' + object + ' .rdo_representative', function(e) {
                if($(this).prop('checked')) {
                    $(this).iCheck('uncheck');
                    removeRepresentative($(this));
                }
            });
        });

        request.fail(function( jqXHR, textStatus ) {
            notie.alert(3, "Request failed: " + textStatus, 3);
        });
    } else {
        var msg = '{% lang file_data_select_empty = "Không có file nào được chọn" %}';
        notie.alert(3, msg, 3);
    }

    $('.vbox-close, .vbox-overlay').trigger('click');
}

function showSettingFiles(setting, img_url)
{
    if (img_url != '' && img_url != undefined) {
        if ($('#' + setting).length) {
            $('#' + setting).val(img_url).trigger('change');
            var imgThumb = $('#frm_' + setting).find('.thumbnail img');

            if (imgThumb.length) {
                imgThumb.attr('src', img_url);
            } else {
                $('#' + setting).parent().before('<div class="thumbnail"><img src="' + img_url + '" class="img-responsive"></div>');
            }
        }
    } else {
        var msg = '{% lang file_data_select_empty = "Không có file nào được chọn" %}';
        notie.alert(3, msg, 3);
    }

    $('.vbox-close, .vbox-overlay').trigger('click');
}

/*
* Script: Get Avatar File
* Author: <phu.lv@vietsol.net>
* Date: 11/08/2017
*/
function showAvatarFiles(avatar, img_url)
{
    if (img_url != '' && img_url != undefined) {
        if ($('#' + avatar).length) {
            $('#' + avatar).val(img_url).trigger('change');
            var imgThumb = $('#frm_' + avatar).find('.thumbnail img');

            if (imgThumb.length) {
                imgThumb.attr('src', img_url);
            } else {
                $('#' + avatar).parent().before('<div class="thumbnail"><img src="' + img_url + '" class="img-responsive"></div>');
            }
        }
    } else {
        var msg = '{% lang file_data_select_empty = "Không có file nào được chọn" %}';
        notie.alert(3, msg, 3);
    }

    $('.vbox-close, .vbox-overlay').trigger('click');
}

function showAttributeFiles(setting, img_url)
{
    if (img_url != '' && img_url != undefined) {
        if ($('#' + setting).length) {
            $('#' + setting).val(img_url).trigger('change');
            var imgThumb = $('#frm_' + setting).find('.thumbnail img');

            if (imgThumb.length) {
                imgThumb.attr('src', img_url);
            } else {
                $('#frm_' + setting).html('<div class="thumbnail"><img src="' + img_url + '" class="img-responsive"></div>');
            }
        }
    } else {
        var msg = '{% lang file_data_select_empty = "Không có file nào được chọn" %}';
        notie.alert(3, msg, 3);
    }

    $('.vbox-close, .vbox-overlay').trigger('click');
}

$(document).ready(function(){
    //iCheck for checkbox and radio inputs
    $('.list_files .rdo_representative').iCheck({
        checkboxClass: 'icheckbox_square-blue',
        radioClass: 'iradio_square-blue'
    }).on('ifChecked', function(event) {
        updateRepresentative($(this));
    });
    $('body').on('ifClicked','.list_files .rdo_representative', function(e) {
        if($(this).prop('checked')) {
            $(this).iCheck('uncheck');
            removeRepresentative($(this));
        }
    });
});
</script>
