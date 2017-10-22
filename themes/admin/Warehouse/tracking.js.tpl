<script src="{{ VENDOR_THEME_URL }}moment/moment.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}bootstrap-daterangepicker/daterangepicker.js"></script>
<script src="{{ VENDOR_THEME_URL }}jquery-number/jquery.number.min.js"></script>
<script type="text/javascript">
$(document).ready(function(){
    $vsAdmin.selectSearch({
        container: $('#warehouse-tracking-view-warehouse'),
        url: '{{ BASE_URL }}warehouse/suggest',
        minimumInputLength: 0
    });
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
   opens: 'left',
   locale: {
      format: 'DD-MM-YYYY'
   }
});
$('#warehouse-tracking-view-date').on('apply.daterangepicker', function($e, $picker){
    var $startDate = $picker.startDate.format('YYYY-MM-DD');
    var $endDate = $picker.endDate.format('YYYY-MM-DD');
    window.location.href = '{{ MODULE_URL }}savedaterange&start_date='+$startDate+'&end_date='+$endDate;
});

$('#warehouse-tracking-view-warehouse').change(function(){
    window.location.href = '{{ MODULE_URL }}tracking/'+$(this).val();
});
/**
 * TRACKING VIEW BY TIME FUNCTIONS
 */
$('body').on('click', '.tracking-item-btn-save', function(){
    var $id = $(this).data('id');
    var $deposit = $('#tracking-item-deposit-'+$id+' input').val();
    var $withdraw = $('#tracking-item-withdraw-'+$id+' input').val();
    var $quantity = $('#tracking-item-quantity-'+$id+' input').val();
    // var $inventory = $('#tracking-item-inventory-'+$id+' input').val();
    var $note = $('#tracking-item-note-input-'+$id).val();
    var $button = $(this);
    var $url = '{{ MODULE_URL }}trackingitem/edit';

    if($deposit < 0 || $withdraw < 0 || $quantity < 0) {
        $('#tracking-item-message-'+$id)
        .removeClass('text-green').addClass('text-red')
        .html('<i class="fa fa-ban"></i> {% lang warehouse_tracking_input_negative = 'Số liệu không được nhỏ hơn 0.' %}');
        return;
    }

    $vsAdmin.post($url, {
        data: { item_id: $id, deposit: $deposit, withdraw: $withdraw, quantity: $quantity, note: $note },// inventory: $inventory },
        success: function($response) {
            var $inventory = $response.trackingItem.inventory;
            $('#tracking-item-deposit-'+$id).html($.number($deposit));
            $('#tracking-item-withdraw-'+$id).html($.number($withdraw));
            $('#tracking-item-quantity-'+$id).html($.number($quantity));
            $('#tracking-item-inventory-'+$id).html($.number($inventory));
            $('#tracking-item-note-'+$id).html($note);

            $('#tracking-item-message-'+$id)
            .removeClass('text-red').addClass('text-green')
            .html('<i class="fa fa-check"></i> '+$response.message);

            $('#tracking-item-btn-edit-'+$id).show()
            .data('deposit', $deposit).data('withdraw', $withdraw)
            .data('quantity', $quantity);//.data('inventory', $inventory);
            $('#tracking-item-note-'+$id).show();
            $('#tracking-item-note-input-'+$id).hide();
            $('#tracking-item-btn-delete-'+$id).show()
            $('#tracking-item-btn-save-'+$id).hide();
            $('#tracking-item-btn-cancel-'+$id).hide();
            $button.hide();
        },
        fail: function($response) {
            $('#tracking-item-message-'+$id)
            .removeClass('text-green').addClass('text-red')
            .html('<i class="fa fa-ban"></i> '+$response.message);
        }
    });
});

$('body').on('click', '.tracking-item-btn-cancel', function(){
    var $id = $(this).data('id');
    var $deposit = $('#tracking-item-btn-edit-'+$id).data('deposit');
    var $withdraw = $('#tracking-item-btn-edit-'+$id).data('withdraw');
    var $quantity = $('#tracking-item-btn-edit-'+$id).data('quantity');
    // var $inventory = $('#tracking-item-btn-edit-'+$id).data('inventory');

    $('#tracking-item-deposit-'+$id).html($.number($deposit));
    $('#tracking-item-withdraw-'+$id).html($.number($withdraw));
    $('#tracking-item-quantity-'+$id).html($.number($quantity));
    // $('#tracking-item-inventory-'+$id).html($.number($inventory));

    $('#tracking-item-note-'+$id).show();
    $('#tracking-item-note-input-'+$id).hide();
    $('#tracking-item-btn-edit-'+$id).show();
    $('#tracking-item-btn-delete-'+$id).show();
    $('#tracking-item-btn-save-'+$id).hide();
    $(this).hide();
});

$('body').on('click', '.tracking-item-btn-edit', function(){
    var $id = $(this).data('id');
    var $deposit = $(this).data('deposit');
    var $withdraw = $(this).data('withdraw');
    var $quantity = $(this).data('quantity');
    // var $inventory = $(this).data('inventory');

    $('#tracking-item-deposit-'+$id)
    .html('<input value="'+$deposit+'" name="deposit" type="number" min="0" class="form-control" />');
    $('#tracking-item-withdraw-'+$id)
    .html('<input value="'+$withdraw+'" name="withdraw" type="number" min="0" class="form-control" />');
    $('#tracking-item-quantity-'+$id)
    .html('<input value="'+$quantity+'" name="quantity" type="number" min="0" class="form-control" />');
    // $('#tracking-item-inventory-'+$id)
    // .html('<input value="'+$inventory+'" name="quantity" type="number" class="form-control" />');
    $('#tracking-item-note-'+$id).hide();
    $('#tracking-item-note-input-'+$id).show();
    $('#tracking-item-btn-save-'+$id).show();
    $('#tracking-item-btn-cancel-'+$id).show();
    $('#tracking-item-btn-delete-'+$id).hide();
    $(this).hide();
});

/**
 * Tracking time functions
 */
$('.tracking-time-btn-save').click(function() {
    var $id = $(this).data('id');
    var $note =  $('#tracking-time-note-'+$id+' input').val();
    var $url = '{{ MODULE_URL }}trackingtime/editnote';
    var $button = $(this);

    $vsAdmin.post($url, {
        data: { tracking_time_id: $id, note: $note },
        success: function($response) {
            $('#tracking-time-note-'+$id).text($note);
            $('#tracking-time-message-'+$id)
            .removeClass('text-red').addClass('text-green')
            .html('<i class="fa fa-check"></i> '+$response.message);

            $('#tracking-time-btn-edit-'+$id).show().data('note', $note);
            $('#tracking-time-btn-cancel-'+$id).hide();
            $button.hide();
        },
        fail: function($response) {
            $('#tracking-time-message-'+$id)
            .removeClass('text-green').addClass('text-red')
            .html('<i class="fa fa-ban"></i> '+$response.message);
        }
    });
});

$('.tracking-time-btn-cancel').click(function(){
    var $id = $(this).data('id');
    var $note =  $('#tracking-time-btn-edit-'+$id).data('note');

    $('#tracking-time-note-'+$id).text($note);
    $('#tracking-time-btn-edit-'+$id).show();
    $('#tracking-time-btn-save-'+$id).hide();
    $(this).hide();
});

$('.tracking-time-btn-edit').click(function(){
    var $id = $(this).data('id');
    var $note = $('#tracking-time-note-'+$id).text();

    $('#tracking-time-note-'+$id).html('<input placeholder="{% lang warehouse_tracking_time_input_note = 'Nhập vào ghi chú' %}" name="note" type="text" class="form-control" value="'+$note+'" />');
    $('#tracking-time-btn-save-'+$id).show();
    $('#tracking-time-btn-cancel-'+$id).show();
    $(this).hide();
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
                var $target = $('.warehouse-tracking-item-row-'+$input.data('id'));
                $('.warehouse-tracking-item-row').not($target).hide().data('show',false);
                $target.show('slow').data('show', true);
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
        var $target = $('.warehouse-tracking-item-row-'+$input.data('id'));
        $('.warehouse-tracking-item-row').not($target).hide().data('show',false);
        if($target.data('show') != true) $target.show('slow').data('show', true);
        else $target.hide().data('show', false);
    }
});
</script>
