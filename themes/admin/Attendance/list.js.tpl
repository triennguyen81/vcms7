<script src="{{ VENDOR_THEME_URL }}moment/moment.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}bootstrap-daterangepicker/daterangepicker.js"></script>
<script src="{{ GLOBAL_ASSETS_URL }}js/vs.url.js"></script>
<script type="text/javascript">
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
    var $startDate = $picker.startDate.format('YYYY-MM-DD');
    var $endDate = $picker.endDate.format('YYYY-MM-DD');
    window.location.href = '{{ MODULE_URL }}all&start_date='+$startDate+'&end_date='+$endDate;
});
$('#attendance-view-status').change(function(){
    if($(this).val() == '-1') {
        $vsURL.remove('status');
        return;
    }

    $vsURL.setParam('status',$(this).val());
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
