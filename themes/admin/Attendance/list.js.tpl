<script src="{{ VENDOR_THEME_URL }}moment/moment.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}bootstrap-daterangepicker/daterangepicker.js"></script>
<script src="{{ GLOBAL_ASSETS_URL }}js/vs.url.js"></script>
<script type="text/javascript">
$vsAdmin.initSelect();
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
    $vsAdmin.selectSearch($userSearchData);
});
// For date range
$('#attendance-view-date').daterangepicker({
    maxDate: new Date,
    startDate: new Date('{{ startTime.format('Y-m-d') }}'),
    endDate: new Date('{{ endTime.format('Y-m-d') }}'),
    ranges: {
       '{% lang datetime_today = 'Hôm nay' %}': [moment(), moment()],
       '{% lang datetime_yesterday = 'Hôm qua' %}': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
       '{% lang datetime_last_7days = '7 ngày qua' %}': [moment().subtract(6, 'days'), moment()],
       '{% lang datetime_last_30days = '30 ngày qua' %}': [moment().subtract(29, 'days'), moment()],
       '{% lang datetime_this_month = 'Tháng này' %}': [moment().startOf('month'), moment().endOf('month')],
       '{% lang datetime_last_month = 'Tháng trước' %}': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
   },
   alwaysShowCalendars: true,
   opens: 'right',
   locale: {
      format: 'DD-MM-YYYY'
   }
});

$('#attendance-view-date').on('apply.daterangepicker', function($e, $picker){
    $('#frm-attendance').submit();
});

$('#attendance-view-status').change(function(){
    $('#frm-attendance').submit();
});

var $viewPanel = $('#attendance-view-panel');
$('.attendance-view').hover(function(){
    $('#attendance-checkin-note').text($(this).data('checkin-note'));
    $('#attendance-checkout-note').text($(this).data('checkout-note'));
    $viewPanel.css({ 'top': $(this).offset().top, 'left': $(this).offset().left-253 });
    $viewPanel.show('slow');
}, function(){
    $viewPanel.hide();
});
</script>
