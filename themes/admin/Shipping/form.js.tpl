<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}autonumeric/autoNumeric.min.js"></script>
{# Area check list functions #}
{% include 'Shipping/area.checklist.js.tpl' %}
{# Attributes #}
{% if SETTING.s(REQUEST.vs(0) ~ '_allow_select_attribute', 1) %}
    {% include 'Attribute/form.input.js.tpl' %}
{% endif %}
{# Tier pricing #}
{% if SETTING.s(REQUEST.vs(0)~'_use_tier_price',0) %}
    {% include 'Product/TierPrice/js.tpl' %}
{% endif %}
{# Ajax modal #}
{% include 'partials/ajax.modal.tpl' %}
{% if SETTING.s(REQUEST.vs(0) ~ '_allow_select_attribute', 0) %}
    {% include 'partials/rte.tpl' %}
{% endif %}
{% include 'partials/daterange.picker.tpl' %}
<script type="text/javascript">
$(document).ready(function() {
    // Initialize for special price start and end date
    initDateRangePicker($(".special-container"),$('.special-picker'));
    // For numeric
    $('#frm-shipping').submit(function(){
        $('.vsnumber').each(function(){
            $(this).val(AutoNumeric.unformat($(this).val()));
        });
    });
    // Submit types
    $('.save-function').click(function(){
        $('#submit-btn').val($(this).data('type')).trigger('click');
    });

    // autoNumeric with defaults
    // $('.vsnumber').autoNumeric('init');
    new AutoNumeric.multiple('.vsnumber', {
        decimalPlaces: {{ SETTING.s(REQUEST.vs(0) ~ '_price_number_decimal', 0) }}
    });
    $.ajaxSetup({ async: false });
    $("#frm-shipping").validate({
        rules: {
            title: {
                required: true
            },
            sku: {
                required: true,
                remote: "{{ MODULE_URL }}checksku/{{ shipping.getId }}"
            },
            slug: {
                required: true
            }
        },
        messages: {
            title: {
                required: "{% lang shipping_input_title = "Vui lòng nhập tên sản phẩm" %}"
            },
            sku: {
                required: "{% lang noedit shipping_input_sku = "Vui lòng nhập mã sản phẩm" %}"
            },
            slug: {
                required: "{% lang noedit shipping_input_slug = "Vui lòng nhập đường dẫn SEO" %}"
            }
        },
    });

    $("#sticker").sticky({topSpacing: 60, zIndex: 999});
});
</script>
{% if not shipping.getId %}
    {% if SETTING.s('shipping_sku_auto_input',1) %}
    <script type="text/javascript">
        // Make sku auto input
        var triggerSkuInput = false;
        $('#shipping-title').change(function(){
            if(triggerSkuInput === false) {
                $('#shipping-sku').val($(this).val());
            }
        });
        // If sku has been modified, remove auto input from title
        $('#shipping-sku').keydown(function(){
            triggerSkuInput = true;
        });
    </script>
    {% endif %}
{% endif %}
