<script src="{{ VENDOR_THEME_URL }}moment/moment.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}bootstrap-datetimepicker/js/bootstrap-datetimepicker.min.js"></script>
<script type="text/javascript">
// Initialize select search for user and product
var $userIgnoreIds = '{{ (pos.users|keys)|join(',') }}';
var $userSearchData = {
    container: $('.select-user'),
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
    $('#attendance-report-month').datetimepicker({
        startView: 'year',
        minView: 'year',
        format: 'mm/yyyy'
    });

    $vsAdmin.selectSearch($userSearchData);
});
</script>
