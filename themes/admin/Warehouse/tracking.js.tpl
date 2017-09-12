<script src="{{ VENDOR_THEME_URL }}moment/moment.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}bootstrap-daterangepicker/daterangepicker.js"></script>
<script type="text/javascript">
$vsAdmin.selectSearch({
    container: $('#warehouse-tracking-view-warehouse'),
    url: '{{ BASE_URL }}warehouse/suggest',
    minimumInputLength: 0
});
// For date range
$('#warehouse-tracking-view-date').daterangepicker({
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
   opens: 'left'
});
$('#warehouse-tracking-view-date').on('apply.daterangepicker', function($e, $picker){
    var $startDate = $picker.startDate.format('YYYY-MM-DD');
    var $endDate = $picker.endDate.format('YYYY-MM-DD');
    window.location.href = '{{ MODULE_URL }}savedaterange&start_date='+$startDate+'&end_date='+$endDate;
});

$('#warehouse-tracking-view-warehouse').change(function(){
    window.location.href = '{{ MODULE_URL }}tracking/'+$(this).val();
});

$('.tracking-detail').click(function() {
    $('#'+$(this).data('target')).trigger('click');
});

$('.btn-tracking-detail').click(function(){
    var $input = $(this);

    if($(this).data('expand') == false) {
        var $url = '{{ MODULE_URL }}trackingdetail';
        var $trackingId = $(this).data('id');

        $vsAdmin.post($url, {
            data: {
                tracking_id: $trackingId
            },
            success: function($response) {
                $input.parents('tr').after($response.html);
                $('.warehouse-tracking-item-row').hide();
                $('.warehouse-tracking-item-row-'+$input.data('id')).show('slow');
            },
            fail: function($response) {
                var $message = $('<p class="text-red"/>');
                $message.text($response.message);
                $input.parents('tr').children('td:nth-child(2)').append($message);
            }
        });

        $input.data('expand',true);
    }
    else {
        $('.warehouse-tracking-item-row').hide();
        $('.warehouse-tracking-item-row-'+$input.data('id')).show('slow');
    }
});
</script>
