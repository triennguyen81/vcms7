<script src="{{ VENDOR_THEME_URL }}moment/moment.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}bootstrap-daterangepicker/daterangepicker.js"></script>
<script type="text/javascript">
// For date range
$('#pos-list-create-date').daterangepicker({
    maxDate: new Date,
    {% if dateRange is not empty %}
    startDate: new Date('{{ dateRange.getStartDate.format('Y-m-d') }}'),
    endDate: new Date('{{ dateRange.getEndDate.format('Y-m-d') }}'),
    {% endif %}
    locale: {
       format: 'DD-MM-YYYY'
    }
}){% if dateRange is empty %}.val(''){% endif %};
$('#pos-list-create-date').on('hide.daterangepicker', function($e, $picker){
    var $startDate = $picker.startDate.format('YYYY-MM-DD');
    var $endDate = $picker.endDate.format('YYYY-MM-DD');
    $('#pos-list-date-range').val($startDate + ' - ' + $endDate);
});

$vsAdmin.tabs($('#pos-list'));
</script>
