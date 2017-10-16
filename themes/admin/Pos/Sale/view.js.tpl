<script src="{{ VENDOR_THEME_URL }}moment/moment.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}bootstrap-daterangepicker/daterangepicker.js"></script>
<script src="{{ VENDOR_THEME_URL }}jquery-number/jquery.number.min.js"></script>
<script type="text/javascript">
// For date range
$('#pos-sale-view-date').daterangepicker({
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
$('#pos-sale-view-date').on('apply.daterangepicker', function($e, $picker){
    var $startDate = $picker.startDate.format('YYYY-MM-DD');
    var $endDate = $picker.endDate.format('YYYY-MM-DD');
    window.location.href = '{{ MODULE_URL }}savedaterange&start_date='+$startDate+'&end_date='+$endDate;
});

$('#pos-sale-view-pos').change(function(){
    window.location.href = '{{ MODULE_URL }}sale/view/'+$(this).val();
});

/**
 * For viewing by sale records
 */
$('body').on('click', '.btn-detail-save', function() {
    var $id = $(this).data('id');
    var $quantity = $('#detail-quantity-'+$id+' input').val();
    var $url = '{{ MODULE_URL }}sale/savedetail';
    var $button = $(this);

    $vsAdmin.post($url, {
        data: { item_id: $id, quantity: $quantity },
        success: function($response) {
            $('#detail-quantity-'+$id).html($.number($response.item.quantity));
            $('#detail-total-'+$id).html('$ '+$.number($response.item.total));

            $('#detail-message-'+$id).removeClass('text-red').addClass('text-green')
            .html('<i class="fa fa-check"></i> '+$response.message);

            $('#detail-btn-edit-'+$id).show().data('quantity', $quantity);
            $('#detail-btn-cancel-'+$id).hide();
            $button.hide();
        },
        fail: function($response) {
            $('#detail-message-'+$id).removeClass('text-green').addClass('text-red')
            .html('<i class="fa fa-ban"></i> '+$response.message);
        }
    });
});

$('body').on('click', '.detail-btn-cancel', function() {
    var $id = $(this).data('id');
    var $quantity = $('#detail-quantity-'+$id+' input').val();

    $('#detail-quantity-'+$id).html($.number($quantity));
    $('#detail-btn-edit-'+$id).show();
    $('#btn-detail-save-'+$id).hide();
    $(this).hide();
});

$('body').on('click', '.sale-detail-btn-edit', function() {
    var $id = $(this).data('id');
    $('#detail-quantity-'+$id)
        .html('<input value="'+$(this).data('quantity')+'" name="quantity" type="text" class="form-control" style="width: 80px; text-align: right;" />');
    $('#btn-detail-save-'+$id).show();
    $('#detail-btn-cancel-'+$id).show();
    $(this).hide();
});

$('.record-sale-detail').click(function() {
    $('#'+$(this).data('target')).trigger('click');
});

$('.record-btn-sale-detail').click(function(){
 var $input = $(this);

 if($(this).data('expand') == false) {
     var $url = '{{ MODULE_URL }}sale/recorddetail';
     var $showPosColumn = {{ pos.getId?0:1 }};
     var $recordId = $(this).data('id');

     $vsAdmin.post($url, {
         data: {
             show_pos_column: $showPosColumn,
             record_id: $recordId
         },
         success: function($response) {
             $input.parents('tr').after($response.html);
             var $target = $('.pos-sale-item-row-'+$input.data('id'));
             $('.pos-sale-item-row').not($target).hide().data('show',false);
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
     var $target = $('.pos-sale-item-row-'+$input.data('id'));
     $('.pos-sale-item-row').not($target).hide().data('show',false);
     if($target.data('show') != true) $target.show('slow').data('show', true);
     else $target.hide().data('show', false);
 }
});
/**
 * For viewing by targets.
 */
$('.target-sale-detail').click(function() {
    $('#'+$(this).data('target')).trigger('click');
});

$('.target-btn-sale-detail').click(function(){
    var $input = $(this);

    if($(this).data('expand') == false) {
        var $url = '{{ MODULE_URL }}sale/targetdetail';
        var $targetId = $(this).data('id');

        $vsAdmin.post($url, {
            data: {
                target_id: $targetId
            },
            success: function($response) {
                $input.parents('tr').after($response.html);
                var $target = $('.pos-sale-item-row-'+$input.data('id'));
                $('.pos-sale-item-row').not($target).hide().data('show', false);
                $target.show('slow').data('show',true);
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
        var $target = $('.pos-sale-item-row-'+$input.data('id'));
        $('.pos-sale-item-row').not($target).hide().data('show',false);
        if($target.data('show') != true) $target.show('slow').data('show', true);
        else $target.hide().data('show', false);
    }
});
</script>
