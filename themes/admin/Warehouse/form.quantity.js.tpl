<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datepicker/bootstrap-datepicker.js"></script>
<script type="text/javascript">
$(".datepicker").datepicker({
    format: "{% lang datetime_format_display_date = 'dd/mm/yyyy' %}",
    endDate: 'now'
});
// Process call when delete a tracking product in warehouse
var deleteWarehouseTracking = function($data) {
    $vsAdmin.post($data.url, {
        data: {
            tracking_id: $data.id
        },
        success: function($response) {
            var $row = $data.object.parents('tr');
            $row.remove();
            $vsAdmin.resetNumber('.warehouse-tracking-no');
        },
        fail: function($response) {
            var $message = $('<span class="text-red"/>');
            $message.text($response.message);
            $input.parent('td:nth-child(2)').append($message);
        }
    });
};
</script>
