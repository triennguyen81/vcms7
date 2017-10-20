<script src="{{ VENDOR_THEME_URL }}moment/moment.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}bootstrap-daterangepicker/daterangepicker.js"></script>
<script src="{{ VENDOR_THEME_URL }}Chart.js/Chart.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}jquery-number/jquery.number.min.js"></script>
<script type="text/javascript">
$(document).ready(function(){
    $vsAdmin.activateMenu('pos/statistic');
    $vsAdmin.selectSearch({
        container: $('#pos-view-pos'),
        url: '{{ BASE_URL }}pos/suggest',
        minimumInputLength: 0
    });
});

// For date range
$('#pos-view-date').daterangepicker({
    maxDate: new Date,
    startDate: new Date('{{ dateRange.getStartDate.format('Y-m-d') }}'),
    endDate: new Date('{{ dateRange.getEndDate.format('Y-m-d') }}'),
    ranges: {
       '{% lang datetime_today = 'Hôm nay' %}': [moment(), moment()],
       '{% lang datetime_yesterday = 'Hôm qua' %}': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
       '{% lang datetime_last_7days = '7 ngày qua' %}': [moment().subtract(6, 'days'), moment()],
       '{% lang datetime_last_30days = '30 ngày qua' %}': [moment().subtract(29, 'days'), moment()],
       '{% lang datetime_this_month = 'Tháng này' %}': [moment().startOf('month'), moment().endOf('month')],
       '{% lang datetime_last_month = 'Tháng trước' %}': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
   },
   alwaysShowCalendars: true,
   opens: 'left',
   locale: {
      format: 'DD-MM-YYYY'
   }
});
$('#pos-view-date').on('apply.daterangepicker', function($e, $picker){
    var $startDate = $picker.startDate.format('YYYY-MM-DD');
    var $endDate = $picker.endDate.format('YYYY-MM-DD');
    window.location.href = '{{ BASE_URL }}pos/savedaterange&start_date='+$startDate+'&end_date='+$endDate;
});
$('#pos-view-pos').change(function(){
    window.location.href = '{{ BASE_URL }}pos/statistic/'+$(this).val();
});
</script>
{% include 'Pos/statistic.chart.js.tpl'%}
