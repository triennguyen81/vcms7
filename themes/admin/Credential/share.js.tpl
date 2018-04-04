<script type="text/javascript">
$vsAdmin.initSelect();
// Initialize select search for user and product
var $userIgnoreIds = '{{ (pos.users|keys)|join(',') }}';
var $userSearchData = {
    container: $('.share-select-user'),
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
}
$(document).ready(function(){
    $vsAdmin.selectSearch($userSearchData);
});

$('#frm-credential-share').submit(function(e) {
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
/**
 * Action called when click on add new row for sharing.
 */
$('body').on('click','.share-btn-add',function(){
    var $differ = $.Deferred();
    var $selector = $(this);
    var $selectUser = null;
    var $selectPermission = null;

    $differ.done(function(){
        var $row = $selector.parents('tr');
        var $newRow = $row.clone();
        // Make select function for select user
        $newRow.find('.share-select-user').each(function(){
            var $select = $(this).clone();
            $select.removeClass('select2-hidden-accessible');
            $select.attr('aria-hidden',false);
            $(this).parent().html($select);
            $selectUser = $select;
            $selectUser.data('user-id', '');
        });
        // Make select function for select group
        $newRow.find('.share-select-permission').each(function(){
            var $select = $(this).clone();
            $select.removeClass('select2-hidden-accessible');
            $select.attr('aria-hidden',false);
            $(this).parent().html($select);
            $selectPermission = $select;
        });
        $selector.parents('tbody').append($newRow);
    }).done(function(){
        $userSearchData.container = $selectUser;
        $vsAdmin.selectSearch($userSearchData);
        $selectPermission.select2();
    });

    $differ.resolve();

    // Change plus button to delete button
    $(this).replaceWith($('<button title="{% lang credential_share_btn_delete_title = 'Xoá chia sẻ này' %}" type="button" class="share-btn-delete btn btn-danger"><i class="fa fa-close"></i></button>'));
    $vsAdmin.resetNumber('.share-no');
});
</script>
