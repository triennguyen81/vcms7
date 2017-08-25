<script src="{{ VENDOR_THEME_URL }}moment/moment.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}bootstrap-daterangepicker/daterangepicker.js"></script>
<script src="{{ VENDOR_THEME_URL }}Chart.js/Chart.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}jquery-number/jquery.number.min.js"></script>
<script type="text/javascript">
// For date range
$('#pos-view-date').daterangepicker({
    maxDate: new Date,
    startDate: new Date('{{ dateRange.getStartDate.format('Y-m-d') }}'),
    endDate: new Date('{{ dateRange.getEndDate.format('Y-m-d') }}')
});
$('#pos-view-date').on('apply.daterangepicker', function($e, $picker){
    var $startDate = $picker.startDate.format('YYYY-MM-DD');
    var $endDate = $picker.endDate.format('YYYY-MM-DD');
    window.location.href = '{{ MODULE_URL }}savedaterange&start_date='+$startDate+'&end_date='+$endDate;
});
$('#pos-view-pos').change(function(){
    window.location.href = '{{ MODULE_URL }}index/'+$(this).val();
});
</script>
{% include 'Pos/index.chart.js.tpl'%}
