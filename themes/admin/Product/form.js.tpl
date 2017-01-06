{% if categorySize > 100 %}
{% set catprefix = 'products_' %}
{% set data = product %}
{% include 'Category/checklist.js.tpl' %}
{% endif %}
{% if productType == constant('VSProductType::CONFIGURABLE') %}
    {% include 'Product/Configurable/js.tpl' %}
{% endif %}
{% if productType != constant('VSProductType::GROUPED') %}
    {% include 'Product/option.js.tpl' %}
<script type="text/javascript">
// Process before sumitting
$('#frm-product').submit(function(){
    // Remove template
    $('#product-option-template,#product-option-input-type-template').remove();
    {% if productType == constant('VSProductType::BUNDLE') or product.getType == constant('VSProductType::BUNDLE') %}
    $('#bundle-option-template').remove();
    {% endif %}
});
</script>
    {# Bundle functions #}
    {% if productType == constant('VSProductType::BUNDLE') or product.getType == constant('VSProductType::BUNDLE') %}
        {% include 'Product/Bundle/bundle.js.tpl' %}
    {% endif %}
{% endif %}
{% if SETTING.s(REQUEST.vs(0) ~ '_allow_select_attribute', 1) %}
    {% include 'Attribute/form.input.js.tpl' %}
{% endif %}
{% if SETTING.s(REQUEST.vs(0)~'_use_tier_price',0) %}
    {% include 'Product/TierPrice/js.tpl' %}
{% endif %}
{% include 'Product/form.tab.related.js.tpl' %}
{% include 'partials/ajax.modal.tpl' %}
{% include 'partials/rte.tpl' %}
{% include 'partials/filer.tpl' %}
{% include 'partials/daterange.picker.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}autonumeric/autoNumeric-min.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    $('#frm-product').submit(function(){
        $('.vsnumber').each(function(){
            $(this).val($(this).autoNumeric('get'));
        });
    });
    // Submit types
    $('.save-function').click(function(){
        $('#submit-btn').val($(this).data('type')).click();
    });

    // autoNumeric with defaults
    $('.vsnumber').autoNumeric('init');

    $('#has-weight').change(function(){
        if($(this).val()==0) {
            $('#weight').prop('disabled',true);
        }
        else {
            $('#weight').prop('disabled',false);
        }
    });
    $("#frm-product").validate({
        rules: {
            title: {
                required: true
            },
            sku: {
                required: true,
                {% if not product.getId %}remote: "{{ MODULE_URL }}checksku/{{ product.getId }}"{% endif %}
            },
            slug: {
                required: true
            }
        },
        messages: {
            title: {
                required: "{% lang product_input_title = "Vui lòng nhập tên sản phẩm" %}"
            },
            sku: {
                required: "{% lang noedit product_input_sku = "Vui lòng nhập mã sản phẩm" %}"
            },
            slug: {
                required: "{% lang noedit product_input_slug = "Vui lòng nhập đường dẫn SEO" %}"
            }
        },
    });

    $("#sticker").sticky({topSpacing: 60, zIndex: 999});
});
</script>
{% if not product.getId %}
	{% include 'partials/slug.tpl' %}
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
