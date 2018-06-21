{% include 'partials/ajax.modal.tpl' %}
<script type="text/javascript">
// Tabbing
$vsAdmin.tabs($('#credential-tab'));
$vsAdmin.initCheckAll('#form_multi_update_cres', '#chkAllCres', '.chkCre');
// Initialize select search for user and product
var $formUserIgnoreIds = '{{ (pos.users|keys)|join(',') }}';
var $formUserSearchData = {
    container: $('.form-share-select-user'),
    url: '{{ BASE_URL }}admin/suggest',
    ignoreIds: function() {
        return $userIgnoreIds;
    },
    displaySelectedMessage: true,
    selectedMessage: '{% lang admin_suggestion_selected = 'Người dùng mà bạn nhập đã được thêm trước đây. Vui lòng kiểm tra danh sách đã nhập.' %}',
    language: {
        errorLoading: function() {
            return '{% lang admin_search_not_found_message = 'Không tìm thấy người dùng mà bạn nhập. Bạn muốn thêm người dùng mới? <a class="create-admin-link" href="#"><b>Bấm vào đây</b></a>.' %}';
        }
    }
};

$(document).ready(function(){
    $vsAdmin.selectSearch($formUserSearchData);
});
/**
 * Delete sharing request
 */
$('#credential-request').on('click', '.btn-delete-request', function() {
    var $btn = $(this);

    $vsAdmin.post('{{ MODULE_URL }}deletesharerequest', {
        data: { requestId: $(this).data('id') },
        success: function($response) {
            notie.alert(1, $response.message, 3);
            $btn.parents('tr').remove();
        },
        fail: function($response) {
            notie.alert(3, $response.message, 3);
        }
    });
});
/**
 * Accept sharing request
 */
$('#credential-request').on('click', '.btn-accept-request', function(){
    var $btn = $(this);

    $vsAdmin.post('{{ MODULE_URL }}acceptsharerequest', {
        data: { requestId: $(this).data('id') },
        success: function($response) {
            notie.alert(1, $response.message, 3);
            $btn.parents('tr').remove();
        },
        fail: function($response) {
            notie.alert(3, $response.message, 3);
        }
    });
});

{% if not item.isSharedToMe and not item.isOwner(ADMIN) %}
$('.btn-share-request').click(function(){
    var $btn = $(this);

    $vsAdmin.post('{{ MODULE_URL }}requestshare',{
        data: { credentialId: $(this).data('id') },
        success: function($response) {
            notie.alert(1, $response.message, 3);
            $btn.removeClass('btn-request');
            $btn.html('<i class="fa fa-check"/>');
            $btn.attr('title','{% lang credential_btn_requested_title = 'Yêu cầu chia sẻ đã được gửi' %}');
        },
        fail: function($response) {
            notie.alert(3, $response.message, 3);
        }
    });
});
{% endif %}
/**
 * Action called when click on add new row for sharing.
 */
$('body').on('click','.form-share-btn-add',function(){
    var $differ = $.Deferred();
    var $selector = $(this);
    var $selectUser = null;
    var $selectPermission = null;

    $differ.done(function(){
        var $row = $selector.parents('tr');
        var $newRow = $row.clone();
        // Make select function for select user
        $newRow.find('.form-share-select-user').each(function(){
            var $select = $(this).clone();
            $select.removeClass('select2-hidden-accessible');
            $select.attr('aria-hidden',false);
            $(this).parent().html($select);
            $selectUser = $select;
            $selectUser.data('user-id', '');
        });
        // Make select function for select permission
        $newRow.find('.share-select-permission').each(function(){
            var $select = $(this).clone();
            $select.removeClass('select2-hidden-accessible');
            $select.attr('aria-hidden',false);
            $(this).parent().html($select);
            $selectPermission = $select;
        });
        $selector.parents('tbody').append($newRow);
    }).done(function(){
        $formUserSearchData.container = $selectUser;
        $vsAdmin.selectSearch($formUserSearchData);
        $selectPermission.select2();
    });

    $differ.resolve();

    // Change plus button to delete button
    $(this).replaceWith($('<button title="{% lang credential_share_btn_delete_title = 'Xoá chia sẻ này' %}" type="button" class="share-btn-delete btn btn-danger"><i class="fa fa-close"></i></button>'));
    $vsAdmin.resetNumber('.form-share-no');
});

$('.btn-copy').click(function(){
    var $credentialId = $(this).data('id');
    var $content = $($(this).data('target')).text();
    $vsAdmin.copyToClipboard($content);
    $(this).addClass('tooltipped').addClass('tooltipped-s');
});

$('body').on('change','.share-permission-autosave', function(e) {
    $vsAdmin.post('{{ MODULE_URL }}changepermission', {
        data: {
            shareId: $(this).data('id'),
            permission: $(this).val()
        },
        success: function($response) {
            console.log($response.message);
        },
        fail: function($response) {
            $vsAdmin.showError($response.message);
        }
    });
});

$('body').on('submit', '#frm-credential-share', function(e) {
    e.preventDefault();

    $vsAdmin.post('{{ MODULE_URL }}share', {
        data: $(this).serialize(),
        success: function($response) {
            notie.alert(1, $response.message, 3);
            $('#modal-ajax').modal('hide');
        },
        fail: function($response) {
            $vsAdmin.showError($response.message);
        }
    });
});

$('body').on('click','.share-btn-delete', function() {
    var $btnDelete = $(this);
    $vsAdmin.post('{{ MODULE_URL }}deleteshare', {
        data: { shareId: $(this).data('id') },
        success: function($response) {
            $btnDelete.parents('tr').remove();
        },
        fail: function($response) {
            $vsAdmin.showError($response.message);
        }
    });
});
</script>
