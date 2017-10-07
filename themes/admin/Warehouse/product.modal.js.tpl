{% include 'partials/slug.tpl' %}
<script type="text/javascript">
// Reset form when modal hide
$('#modal-warehouse-product').on('hide.bs.modal', function ($event) {
    $('#frm-warehouse-product').trigger('reset');
});

var $warehouseProductQuickCreateCallback = null;
$('#modal-warehouse-product').on('show.bs.modal', function (event) {
    var $button = $(event.relatedTarget); // Button that triggered the modal
    if(!$vsSystem.isEmpty($button.data('callback'))) {
        $warehouseProductQuickCreateCallback = $button.data('callback');
    }
});

var $warehouseModalUnitSearchData = {
    container: $('.product-unit'),
    url: '{{ BASE_URL }}product/suggest/unit',
    tags: true,
    tokenSeparators: [';',','],
    language: {
        errorLoading: function() {
            return '{% lang product_unit_search_not_found = 'Đơn vị tính này chưa được thêm vào hệ thống trước đây. Bấm ENTER để thêm đơn vị mới.' %}'
        }
    }
}

$(document).ready(function(){
    $vsAdmin.selectSearch($warehouseModalUnitSearchData);
});
// For numeric
$('#frm-warehouse-product').submit(function(e) {
    $('.vsnumber').each(function(){
        $(this).val($(this).autoNumeric('get'));
    });

    e.preventDefault();
});
// autoNumeric with defaults
$('.vsnumber').autoNumeric('init');
$('#frm-warehouse-product').validate({
    rules: {
        title: {
            required: true
        },
        sku: {
            required: true
        }
    },
    messages: {
        title: {
            required: '{% lang product_input_title = 'Vui lòng nhập tên sản phẩm' %}'
        },
        sku: {
            required: '{% lang noedit product_input_sku = 'Vui lòng nhập mã sản phẩm' %}'
        }
    },
    submitHandler: function(form) {
        var $url = $('#frm-warehouse-product').attr('action');
        $.post($url, $('#frm-warehouse-product').serialize())
        .done(function(data) {
            if(false == data.status) {
                $('#warehouse-product-modal-error-message').html(data.message);
                $('#warehouse-product-modal-error').show('slow');
            }
            else {
                $vsSystem.call($warehouseProductQuickCreateCallback, data);
                $('#modal-warehouse-product').modal('hide');
                $('#frm-warehouse-product').trigger('reset');
                $("#warehouse-product-unit").val('').trigger('change');
                $('#warehouse-product-admin-modal-error').hide();
            }
        })
        .fail(function( jqXHR, textStatus ) {
            $('#warehouse-product-modal-error-message').html(data.message);
            $('#warehouse-product-modal-error').show('slow');
        });
    }
});
</script>
{% if SETTING.s('product_sku_auto_input',1) %}
<script type="text/javascript">
    // Make sku auto input
    var triggerSkuInput = false;
    $('#warehouse-product-title').change(function(){
        if(triggerSkuInput === false || $vsSystem.isEmpty($('#warehouse-product-sku').val())) {
            $('#warehouse-product-sku').val($(this).val());
            triggerSkuInput = false; // Switch to false again
        }
    });
    // If sku has been modified, remove auto input from title
    $('#warehouse-product-sku').keydown(function(){
        triggerSkuInput = true;
    });
</script>
{% endif %}
