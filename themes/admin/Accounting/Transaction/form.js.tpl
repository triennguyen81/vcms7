{% include 'Profile/form.modal.tpl' %}
{% include 'Profile/form.modal.js.tpl' %}
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datepicker/bootstrap-datepicker.js"></script>
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}autonumeric/autoNumeric-min.js"></script>
<script type="text/javascript">
$(".datepicker").datepicker({
    format: "{% lang datetime_format_display_date = 'dd/mm/yyyy' %}",
    endDate: 'now'
});

// autoNumeric with defaults
$('.vs-number').autoNumeric('init');
$('#frm-accounting-transaction').submit(function(){
    $('.vs-number').each(function(){
        $(this).val($(this).autoNumeric('get'));
    });
});

// Apply select2 remote search
$(document).ready(function(){
    $vsAdmin.selectSearch({
        container: $('.accounting-person'),
        url: '{{ BASE_URL }}profile/suggest'
    });
    $vsAdmin.selectSearch({
        container: $('.accounting-transaction-category'),
        url: '{{ MODULE_URL }}suggestcategories/{{ accounting.getId }}/{{ constant('VSAccountingTransactionType::DEPOSIT') }}',
        tags: true,
        language: {
            errorLoading: function() {
                return '{% lang accounting_search_category_not_found = 'Không tìm thấy hạng mục, nhấm phím ENTER để tạo mới hạng mục mà bạn nhập.' %}';
            }
        }
    });
});

// Callback function after creating deliver profile
var accountingCreateProfile = function(data) {
    var $profile = data.profile;
    $('.accounting-person').select2({ data: [{ id: $profile.id, text: $profile.first_name + ' ' + $profile.last_name }] });
    $('.accounting-person').val($profile.id).trigger('change');

    $('#modal-profile').modal('hide');
    $('#frm-profile').trigger('reset');
}
</script>
