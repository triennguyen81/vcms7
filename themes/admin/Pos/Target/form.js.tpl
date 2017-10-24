<script src="{{ VENDOR_THEME_URL }}moment/moment.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}bootstrap-daterangepicker/daterangepicker.js"></script>
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}autonumeric/autoNumeric-min.js"></script>
<script type="text/javascript">
$('#pos-target-pos').change(function(){
    window.location.href = '{{ MODULE_URL }}target/'+$(this).val();
});

// For date range
$('#pos-view-date').daterangepicker({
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

$('#pos-view-date').on('apply.daterangepicker', function($e, $picker){
    var $startDate = $picker.startDate.format('YYYY-MM-DD');
    var $endDate = $picker.endDate.format('YYYY-MM-DD');
    window.location.href = '{{ MODULE_URL }}savedaterange&start_date='+$startDate+'&end_date='+$endDate;
});

var $productIgnoreIds = '{% for target in pos.targets %}{{ target.getProductId }}{% if not loop.last %},{% endif %}{% endfor %}';
var $productSearchData = {
    container: $('.pos-select-product'),
    url: '{{ BASE_URL }}product/suggest',
    ignoreIds: function() {
        return $productIgnoreIds;
    },
    displaySelectedMessage: true,
    language: {
        errorLoading: function() {
            return '{% lang product_search_not_found_message = 'Không tìm thấy sản phẩm. Bạn muốn thêm sản phẩm mới, <a class="create-product-link" href="#" data-toggle="modal" data-target="#modal-product" data-callback="targetCreateProduct">bấm vào đây</a>.' %}'
        },
        selectedMessage: function() {
            return '{% lang product_suggestion_seleted = 'Sản phẩm mà bạn nhập đã được thêm trước đây. Vui lòng kiểm tra danh sách đã nhập.' %}';
        }
    }
}

$(document).ready(function(){
    $vsAdmin.selectSearch($productSearchData);
});

var targetDayCreateProduct = function(data) {
    var $product = data.product;
    $lastSelect = $('.pos-select-product-day').last();
    if($lastSelect.val() == '') {
        $lastSelect.select2({ data: [{ id: $product.id, text: $product.title }] });
        $lastSelect.val($product.id).trigger('change');
    }
    else {
        $('.pos-target-btn-add').trigger('click');
        $lastSelect = $('.pos-select-product-day').last();
        $lastSelect.select2({ data: [{ id: $product.id, text: $product.title }] });
        $lastSelect.val($product.id).trigger('change');
    }

    $('#modal-product').modal('hide');
    $('#frm-product').trigger('reset');
};

var targetWeekDayCreateProduct = function(data) {
    var $product = data.product;
    $lastSelect = $('.pos-select-product-weekday').last();
    if($lastSelect.val() == '') {
        $lastSelect.select2({ data: [{ id: $product.id, text: $product.title }] });
        $lastSelect.val($product.id).trigger('change');
    }
    else {
        $('.pos-target-btn-add').trigger('click');
        $lastSelect = $('.pos-select-product-weekday').last();
        $lastSelect.select2({ data: [{ id: $product.id, text: $product.title }] });
        $lastSelect.val($product.id).trigger('change');
    }
};

// Auto save for old target
$('body').on('change','.pos-target-autosave', function() {
    var $url = '{{ MODULE_URL }}changetarget';
    var $input = $(this);

    $vsAdmin.post($url, {
        data: { target_id: $(this).data('target-id'), weekdays_target_id: $(this).data('id'), day: $(this).data('day'), target: $(this).val() },
        success: function() {},
        fail: function($response) {
            var $message = $('<span class="text-red"/>');
            $message.text($response.message);
            $input.parents('tr').children('td:nth-child(2)').append($message);
        }
    })
});


$('.target-day-autosave').change(function(){
    var $url = '{{ MODULE_URL }}targetday';
    $vsAdmin.post($url, {
        data: {
            target_id: $(this).data('id'),
            date: $(this).data('date'),
            quantity: $(this).val()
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
});

$('body').on('click','.pos-target-btn-add',function(){
    var $differ = $.Deferred();
    var $selector = $(this);
    var $selectProduct = null;
    var $type = $(this).data('type');

    $differ.done(function(){
        var $row = $selector.parents('tr');
        var $newRow = $row.clone();
        // Make select function for select user
        $newRow.find('.pos-select-product').each(function(){
            var $select = $(this).clone();
            $select.removeClass('select2-hidden-accessible');
            $select.attr('aria-hidden',false);
            $(this).parent().html($select);
            $selectProduct = $select;
            $selectProduct.attr('data-product-id','');
        });
        $selector.parents('tbody').append($newRow);
    }).done(function(){
        $productSearchData.container = $selectProduct;
        $vsAdmin.selectSearch($productSearchData);
    });

    $differ.resolve();

    // Change plus button to delete button
    $(this).replaceWith($('<button data-type="'+$type+'" title="{% lang pos_btn_delete_target_title = 'Xoá chỉ tiêu cho sản phẩm này' %}" type="button" class="pos-target-btn-delete btn btn-danger"><i class="fa fa-close"></i></button>'));
    $vsAdmin.resetNumber('.target-'+$type+'-no');
});

$('body').on('click','.pos-target-btn-delete', function(){
    var $row = $(this).parents('tr');
    var $type = $(this).data('type');
    var $btnDelete = $(this);

    $productIgnoreIds = $vsString.remove($(this).data('id'), $productIgnoreIds, ',');
    // For editing
    if(!$vsSystem.isEmpty($(this).data('id'))) {
        var $url = '{{ MODULE_URL }}removetarget';

        $vsAdmin.post($url, {
            data: {
                target_id: $(this).data('id')
            },
            success: function($response) {
                $row.remove();
                $vsAdmin.resetNumber('.target-'+$type+'-no');
                if($vsSystem.isDefined($('#'+$btnDelete.data('target')))) {
                    $('#'+$btnDelete.data('target')).data('id',false);
                    $('#'+$btnDelete.data('target')).trigger('click');
                }
            },
            fail: function($response) {
                $('#ajax-error').show('slow');
                $('#ajax-error-msg').text($response.message);
            }
        });
    } else {
        $row.remove();
        $vsAdmin.resetNumber('.target-'+$type+'-no');
    }
});
</script>
