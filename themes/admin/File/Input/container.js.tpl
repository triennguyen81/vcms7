<script type="text/javascript">
initVSCheck();

$('body').on('ifChecked', '.file-featured-check', function() {
    var $fileId = $(this).data('id');
    var $group = $(this).data('group');
    var $object = $(this).data('object');
    var $objectId = $(this).data('object-id');
    var $input = $(this);

    if(!$vsSystem.isEmpty($fileId)) {
        $vsAdmin.post('{{ BASE_URL }}file/data/setfeatured', {
            data: {
                file_id: $fileId,
                group: $group,
                object_type: $object,
                object_id: $objectId
            },
            success: function($response) {
                $input.parents('.list-files').find('.file_representative').removeClass('file_representative');
                $input.parents('.thumbnail').addClass('file_representative');
                notie.alert(1, $response.message, 3);
            },
            fail: function($response) {
                $vsAdmin.showError($response.message);
            }
        });
    } else {
        $input.parents('.list-files').find('.file_representative').removeClass('file_representative');
        $input.parents('.thumbnail').addClass('file_representative');
    }
});

$('body').on('click', '.file-btn-delete-data', function(){
    var $object = $(this).data('object');
    var $objectId = $(this).data('object-id');
    var $btnDelete = $(this);

    if(!$vsSystem.isEmpty($object) && !$vsSystem.isEmpty($objectId)) {
        $vsAdmin.post('{{ BASE_URL }}file/data/delete', {
            data: {
                file_id: $btnDelete.data('id'),
                object_type: $object,
                object_id: $objectId
            },
            success: function($response) {
                $btnDelete.parents('.file-container').remove();
            },
            fail: function($response) {
                $vsAdmin.showError($response.message);
            }
        });
    }
    else $(this).parents('.file-container').remove();
});

$('body').on('click', '.file-link-delete-all', function($event){
    $($(this).data('target')+' .file-btn-delete-data').trigger('click');
    $vsAdmin.hideMessage();
    $event.preventDefault();
});

/**
 * Preprocessing callback before browser open.
 * @param  {Object} $obj
 * @return boolean
 */
var fileBrowserOpen = function($obj) {
    var $target = $('#'+$obj.data('target')+' .file-selected');
    var $quantity = $target.length;
    // Check file limit
    if($quantity >= $obj.data('limit')) {
        $vsAdmin.showError('{% lang file_select_over_limit = 'Bạn không thể chọn quá số lượng file cho phép!' %}');
        var $infoMessage = '{% lang file_select_over_limit_info = 'Để chọn file khác, bạn cần xoá file cũ. Nếu bạn muốn xoá toàn bộ file hiện tại,' %}'
            + '<a data-target="'+$obj.data('target')+'" href="#" class="file-link-delete-all"><b>'+ '{% lang global_click_here = 'bấm vào đây' %}'+'</b>';
        $vsAdmin.showInfo($infoMessage);
        return false;
    }

    var $ignoreIds = [];
    $target.each(function(){
        $ignoreIds.push($(this).data('id'));
    });

    var $paramURL = '&quantity='+$quantity+'&ignore_ids='+$ignoreIds.join(',');

    return $paramURL;
};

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

function updateFileInfo($obj, $key) {
    var $itemId = $obj.data('object-id');

    if ($itemId == '') {
        return;
    }

    $obj.next().remove();
    $obj.parent().removeClass('has-success has-feedback').addClass('has-feedback')
    $obj.after('<i class="fa fa-spinner fa-pulse form-control-feedback"></i>');

    $vsAdmin.post($baseURL + 'file/data/update', {
        data: {
            key        : $key,
            value      : $obj.val(),
            id         : $obj.data('file'),
            objectType : $obj.data('object'),
            group      : $obj.data('group'),
            itemId     : $itemId
        },
        success: function($response) {
            $obj.parent().addClass('has-success');
            $obj.next().removeClass('fa-spinner fa-pulse').addClass('fa-check');
        },
        fail: function($response) {
            $obj.parent().addClass('has-error');
            $obj.next().removeClass('fa-spinner fa-pulse').addClass('fa-close');
        }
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
            url: $baseURL + "file/RemoveRepresentative",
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
    $('body').on('ifClicked','.list_files .rdo_representative', function(e) {
        if($(this).prop('checked')) {
            $(this).iCheck('uncheck');
            removeRepresentative($(this));
        }
    });
});
</script>
