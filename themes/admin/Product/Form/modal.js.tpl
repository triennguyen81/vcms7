{% include 'partials/slug.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}autonumeric/autoNumeric-min.js"></script>
<script type="text/javascript">
var $unitSearchData = {
    container: $('.product-unit'),
    url: '{{ BASE_URL }}product/suggest/unit',
    tags: true,
    tokenSeparators: [';']
}

$(document).ready(function(){
    $vsAdmin.selectSearch($unitSearchData);
});
// For numeric
$('#frm-product').submit(function(e) {
    $('.vsnumber').each(function(){
        $(this).val($(this).autoNumeric('get'));
    });

    e.preventDefault();
});
// autoNumeric with defaults
$('.vsnumber').autoNumeric('init');
$('#frm-product').validate({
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
        var $url = $('#frm-product').attr('action');
        $.post($url, $('#frm-product').serialize())
        .done(function(data) {console.log(data);
            if(false == data.status) {
                $('#product-modal-error-message').html(data.message);
                $('#product-modal-error').show('slow');
            }
            else {
                if(typeof $productQuickCreateCallback !== 'undefined') {
                    $productQuickCreateCallback(data);
                }
            }
        })
        .fail(function( jqXHR, textStatus ) {
            $('#admin-modal-error-message').html(data.message);
            $('#admin-modal-error').show('slow');
        });
        console.log($url);
    }
});
</script>
{% if SETTING.s('product_sku_auto_input',1) %}
<script type="text/javascript">
    // Make sku auto input
    var triggerSkuInput = false;
    $('#product-title').change(function(){
        if(triggerSkuInput === false) {
            $('#product-sku').val($(this).val());
        }
    });
    // If sku has been modified, remove auto input from title
    $('#product-sku').keydown(function(){
        triggerSkuInput = true;
    });
</script>
{% endif %}
