<script src="{{ VENDOR_THEME_URL }}bootstrap-datetimepicker/js/bootstrap-datetimepicker.min.js"></script>
<script type="text/javascript">
// Initialize select search for user
var $formUserSearchData = {
    container: $('.attendance-select-user'),
    url: '{{ BASE_URL }}admin/suggest',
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
    $(".attendance-datetime").datetimepicker({
        format: "dd/mm/yyyy hh:ii"
    });
});
</script>
