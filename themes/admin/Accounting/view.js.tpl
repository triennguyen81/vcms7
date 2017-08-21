<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datepicker/bootstrap-datepicker.js"></script>
{% if LANG.getContentLanguage.getCode != 'en' %}
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datepicker/locales/bootstrap-datepicker.{{ LANG.getContentLanguage.getCode }}.js"></script>
{% endif %}
<script type="text/javascript">
$('#accounting-date-range').datepicker({
    inputs: $('.date-picker'),
    format: '{% lang datetime_format_display_date = 'dd/mm/yyyy' %}',
    language: '{{ LANG.getContentLanguage.getCode }}',
    todayBtn: 'linked',
    clearBtn: true,
    endDate: 'now'
});

$('#accounting-account').change(function(){
    window.location.href = '{{ MODULE_URL }}view/'+$(this).val();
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
