<script type="text/javascript">
$('body').on('click', '.file-visible', function($event){
    var $fileDataId = $(this).data('id');
    var $target = $(this);

    $vsAdmin.post('{{ BASE_URL }}file/data/visible', {
        data: { file_data_id: $fileDataId },
        success: function($response) {
            // Just change css calss
            if($target.hasClass('fa-eye')) {
                $target.removeClass('fa-eye');
                $target.addClass('fa-eye-slash');
            } else {
                $target.removeClass('fa-eye-slash');
                $target.addClass('fa-eye');
            }
        },
        fail: function($response) {
            notie.alert(3, $response.message, 3);
        }
    });
});

$('body').on('click', '.file-btn-approve', function($event) {
    var $fileDataId = $(this).data('id');
    var $target = $(this);

    $vsAdmin.post('{{ BASE_URL }}file/data/approve', {
        data: { file_data_id: $fileDataId },
        success: function($response) {
            $target.parents('.file-container').find('.file-not-approved').removeClass('file-not-approved');
            $target.parents('.file-approving-container').remove();
            notie.alert(1, $response.message, 3);
        },
        fail: function($response) {
            notie.alert(3, $response.message, 3);
        }
    });
});
/**
 * Process checking featured file.
 * @param  {Object} $event - Event object.
 */
$('body').on('ifChecked ifUnchecked', '.file-featured-check', function($event) {
    var $fileId = $(this).data('file-id');
    var $group = $(this).data('group');
    var $object = $(this).data('object');
    var $objectId = $(this).data('object-id');
    var $input = $(this);
    // For checked
    if($event.type == 'ifChecked') {
        if(!$vsSystem.isEmpty($fileId)) {
            $vsAdmin.post('{{ BASE_URL }}file/data/setfeatured', {
                data: {
                    file_id: $fileId,
                    group: $group,
                    object_type: $object,
                    object_id: $objectId
                },
                success: function($response) {
                    $input.parents('.list-files').find('.featured').removeClass('featured');
                    $input.parents('.thumbnail').addClass('featured');
                    notie.alert(1, $response.message, 3);
                },
                fail: function($response) {
                    $vsAdmin.showError($response.message);
                }
            });
        } else {
            $input.parents('.list-files').find('.featured').removeClass('featured');
            $input.parents('.thumbnail').addClass('featured');
        }
    }
    else if($event.type == 'ifUnchecked') {
        if(!$vsSystem.isEmpty($fileId)) {
            $vsAdmin.post('{{ BASE_URL }}file/data/removefeatured', {
                data: {
                    group: $group,
                    object_type: $object,
                    object_id: $objectId
                },
                success: function($response) {
                    $input.parents('.thumbnail').removeClass('featured');
                    notie.alert(1, $response.message, 3);
                },
                fail: function($response) {
                    $vsAdmin.showError($response.message);
                }
            });
        }
        else {
            $input.parents('.thumbnail').removeClass('featured');
        }
    }
});
/**
 * Process when click delete file button.
 */
$('body').on('click', '.file-data-btn-delete', function(){
    var $fileDataId = $(this).data('id');
    var $btnDelete = $(this);
    // If file data id is not empty, process ajax call for delete
    if(!$vsSystem.isEmpty($fileDataId)) {
        $vsAdmin.post('{{ BASE_URL }}file/data/delete', {
            data: { file_data_id: $fileDataId },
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
/**
 * Process when click on delete all files link.
 * @param  {Object} $event - Event object.
 */
$('body').on('click', '.file-link-delete-all', function($event){
    $($(this).data('target')+' .file-data-btn-delete').trigger('click');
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
        $ignoreIds.push($(this).data('file-id'));
    });

    var $paramURL = '&quantity='+$quantity+'&ignore_ids='+$ignoreIds.join(',');

    return $paramURL;
};

$('body').on('change', '.file-data-field', function() {
    var $fileDataId = $(this).data('id');
    var $fileDataField = $(this).data('field');
    var $input = $(this);

    if($vsSystem.isEmpty($fileDataId)) return;

    $input.next().remove();
    $input.parent().removeClass('has-success has-feedback').addClass('has-feedback');
    $input.after('<i class="fa fa-spinner fa-pulse form-control-feedback"></i>');

    $vsAdmin.post($baseURL + 'file/data/update', {
        data: {
            id    : $fileDataId,
            field : $fileDataField,
            value : $(this).val()
        },
        success: function($response) {
            $input.parent().addClass('has-success');
            $input.next().removeClass('fa-spinner fa-pulse').addClass('fa-check');
        },
        fail: function($response) {
            $input.parent().addClass('has-error');
            $input.next().removeClass('fa-spinner fa-pulse').addClass('fa-close');
        }
    });
});

$(document).ready(function(){
    $('body').on('ifClicked','.list-files .file-featured-check', function(e) {
        if($(this).is(':checked')) {
            $(this).iCheck('uncheck');
        }
    });
});
</script>
