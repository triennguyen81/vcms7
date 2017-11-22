<script type="text/javascript" src="{{ VENDOR_THEME_URL }}autonumeric/autoNumeric-min.js"></script>
<script type="text/javascript">
$('#warehouse-target-pos').change(function(){
    window.location.href = '{{ MODULE_URL }}target/'+$(this).val();
});

$('.warehouse-field-autosave').change(function(){
    $vsAdmin.post('{{ MODULE_URL }}savefield',{
        data: { warehouse_id: $(this).data('id'), field: $(this).data('field'), value: $(this).val() },
        success: function() {},
        fail: function($response) {
            $vsAdmin.showError($response.message);
        }
    });
});

var $warehouseProductIgnoreIds = '{% for tracking in trackings %}{{ tracking.getProductId }}{% if not loop.last %},{% endif %}{% endfor %}';
var $warehouseProductSearchData = {
    container: $('.warehouse-select-product'),
    url: '{{ BASE_URL }}product/suggest',
    ignoreIds: function() {
        return $warehouseProductIgnoreIds;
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

// Select2 remote search config for product unit
var $warehouseUnitSearchData = {
    container: $('.warehouse-tracking-unit'),
    url: '{{ BASE_URL }}product/suggest/unit',
    tags: true
}
// Apply select2 remote search
$(document).ready(function(){
    $vsAdmin.selectSearch($warehouseProductSearchData);
    $vsAdmin.selectSearch($warehouseUnitSearchData);
});

var targetWeekDayCreateProduct = function(data) {
    var $product = data.product;
    $lastSelect = $('.warehouse-select-product-weekday').last();
    if($lastSelect.val() == '') {
        $lastSelect.select2({ data: [{ id: $product.id, text: $product.title }] });
        $lastSelect.val($product.id).trigger('change');
    }
    else {
        $('.warehouse-target-btn-add').trigger('click');
        $lastSelect = $('.warehouse-select-product-weekday').last();
        $lastSelect.select2({ data: [{ id: $product.id, text: $product.title }] });
        $lastSelect.val($product.id).trigger('change');
    }
};

// Process call when product changed on warehouse tracking record
$('body').on('change','.warehouse-select-product-weekday', function() {
    var $productId = $(this).val();
    var $url = '{{ BASE_URL }}product/productunit';
    var $input = $(this);

    $vsAdmin.post($url, {
        data: {
            product_id: $productId
        },
        success: function($response) {
            $input.parents('tr').find('.warehouse-tracking-unit').each(function(){
                var $unit = $response.unit;
                // Getting current select2 data
                var $selectData = $(this).select2('data');
                // Push more data
                $selectData.push({ id: $unit.id, text: $unit.title });
                // Reset data with new option
                $(this).select2("data", $selectData, true);
                // Append new option
                $(this).append('<option value='+$unit.id+'>'+$unit.title+'</option>');
                $(this).val($response.unit.id).trigger('change');
            });
        },
        fail: function($response) {
            var $message = $('<span class="text-red"/>');
            $message.text($response.message);
            $input.parent('td:nth-child(2)').append($message);
        }
    });
});

// Auto save for old target
$('body').on('change','.warehouse-target-autosave', function() {
    var $url = '{{ MODULE_URL }}changetarget';
    var $input = $(this);

    $vsAdmin.post($url, {
        data: { tracking_id: $(this).data('tracking-id'), weekdays_target_id: $(this).data('id'), day: $(this).data('day'), target: $(this).val() },
        success: function() {},
        fail: function($response) {
            var $message = $('<span class="text-red"/>');
            $message.text($response.message);
            $input.parents('tr').children('td:nth-child(2)').append($message);
        }
    })
});

$('body').on('click','.warehouse-target-btn-add',function(){
    var $differ = $.Deferred();
    var $selector = $(this);
    var $selectProduct = null;
    var $type = $(this).data('type');

    $differ.done(function(){
        var $row = $selector.parents('tr');
        var $newRow = $row.clone();
        // Make select function for select user
        $newRow.find('.warehouse-select-product').each(function(){
            var $select = $(this).clone();
            $select.removeClass('select2-hidden-accessible');
            $select.attr('aria-hidden',false);
            $(this).parent().html($select);
            $selectProduct = $select;
            $selectProduct.attr('data-product-id','');
        });
        $selector.parents('tbody').append($newRow);
        // Make select function for select unit
        $newRow.find('.warehouse-tracking-unit').each(function(){
            var $select = $(this).clone();
            $select.removeClass('select2-hidden-accessible');
            $select.attr('aria-hidden',false);
            $(this).parent().html($select);
            $selectUnit = $select;
        });
        $newRow.find('input').val('');
        $selector.parents('tbody').append($newRow);
    }).done(function(){
        $warehouseProductSearchData.container = $selectProduct;
        $warehouseUnitSearchData.container = $selectUnit;

        $vsAdmin.selectSearch($warehouseProductSearchData);
        $vsAdmin.selectSearch($warehouseUnitSearchData);
    });

    $differ.resolve();

    // Change plus button to delete button
    $(this).replaceWith($('<button data-type="'+$type+'" title="{% lang pos_btn_delete_target_title = 'Xoá chỉ tiêu cho sản phẩm này' %}" type="button" class="warehouse-target-btn-delete btn btn-danger"><i class="fa fa-close"></i></button>'));
    $vsAdmin.resetNumber('.target-'+$type+'-no');
});

$('body').on('click','.warehouse-target-btn-delete', function(){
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
