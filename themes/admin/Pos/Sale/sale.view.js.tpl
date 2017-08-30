<script src="{{ VENDOR_THEME_URL }}moment/moment.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}bootstrap-daterangepicker/daterangepicker.js"></script>
<script type="text/javascript">
// For date range
$('#pos-sale-view-date').daterangepicker({
    maxDate: new Date,
    startDate: new Date('{{ dateRange.getStartDate.format('Y-m-d') }}'),
    endDate: new Date('{{ dateRange.getEndDate.format('Y-m-d') }}')
});
$('#pos-sale-view-date').on('apply.daterangepicker', function($e, $picker){
    var $startDate = $picker.startDate.format('YYYY-MM-DD');
    var $endDate = $picker.endDate.format('YYYY-MM-DD');
    window.location.href = '{{ MODULE_URL }}savedaterange&start_date='+$startDate+'&end_date='+$endDate;
});

$('#pos-sale-view-pos').change(function(){
    window.location.href = '{{ MODULE_URL }}sale/view/'+$(this).val();
});

$('.target-sale-detail').click(function() {
    $('#'+$(this).data('target')).trigger('click');
});

$('.btn-sale-detail').click(function(){
    var $input = $(this);

    if($(this).data('expand') == false) {
        var $url = '{{ MODULE_URL }}sale/detail';
        var $targetId = $(this).data('id');

        $vsAdmin.post($url, {
            data: {
                target_id: $targetId
            },
            success: function($response) {
                $input.parents('tr').after($response.html);
                $('.pos-sale-item-row').hide();
                $('.pos-sale-item-row-'+$input.data('id')).show('slow');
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
        $('.pos-sale-item-row').hide();
        $('.pos-sale-item-row-'+$input.data('id')).show('slow');
    }
});
</script>
