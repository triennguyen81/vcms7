<script src="{{ VENDOR_THEME_URL }}moment/moment.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}bootstrap-daterangepicker/daterangepicker.js"></script>
<script type="text/javascript">
// For date range
$('#accounting-view-date').daterangepicker({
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
$('#accounting-view-date').on('apply.daterangepicker', function($e, $picker){
    var $startDate = $picker.startDate.format('YYYY-MM-DD');
    var $endDate = $picker.endDate.format('YYYY-MM-DD');
    window.location.href = '{{ MODULE_URL }}savedaterange&start_date='+$startDate+'&end_date='+$endDate;
});

$('#accounting-account').change(function(){
    window.location.href = '{{ MODULE_URL }}transaction/view/'+$(this).val();
});

$('#transaction-type').change(function() {
    var $url = "{{ MODULE_URL }}categories";
    var $transactionType = $(this).val();

    $vsAdmin.post($url, {
        data: {
            accounting_id: {{ accounting.getId }},
            transaction_type: $(this).val()
        },
        success: function($response) {
            var $categorySelect = $('#transaction-category');
            var $firstOption = $categorySelect.children().first();
            $categorySelect.html('').append($firstOption);

            $.each($response.categories, function($index, $category){
                $option = $('<option value="'+ $category.id +'">'+ $category.title +'</option>');
                $categorySelect.append($option);
            });
        },
        fail: function($response) {
            console.log($response.message);
            var $categorySelect = $('#transaction-category');
            var $firstOption = $categorySelect.children().first();
            $categorySelect.html('').append($firstOption);
        }
    });
});
</script>
