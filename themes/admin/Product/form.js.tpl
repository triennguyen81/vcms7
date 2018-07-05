<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}autonumeric/autoNumeric.min.js"></script>
{# Related articles #}
{% if SETTING.s(REQUEST.vs(0)~'_has_related_article',0) %}
    {% include 'partials/ajax.modal.tpl'%}
    {# List articles javascript #}
    {% set articleContainerId = "article-list" %}
    {% set items = product.articles %}
    {% set objectId = product.getId %}
    {% include 'Article/list.articles.js.tpl' %}
<script type="text/javascript">
/*$('#article-list').on('click','.remove-article',function(){
    var $articleItem = $(this).parents('.article-item');
    {% if product.getId %}
    var $url = "{{ BASE_URL }}article/deleterelated/{{ product.getId }}";
    var $articleId = $(this).data('id');
    $.get($url, { article_id: $articleId, type: 'Product' })
    .done(function(data){
        if(data.status == false) notie.alert(3, data.message, 3);
        else $articleItem.remove();
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
    {% else %} $articleItem.remove();
    {% endif %}
});*/
</script>
{% endif %}
{# Category #}
{% set categoryPrefix = 'products_' %}
{% set data = product %}
{% include 'Category/checklist.js.tpl' %}
{# Configurable product #}
{% if productType == constant('VSProductType::CONFIGURABLE') %}
    {% include 'Product/Configurable/js.tpl' %}
{% endif %}
{# Product option. Only grouped product don't have option #}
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
{# Business #}
{% if SETTING.s(REQUEST.vs(0) ~ '_use_business', 0) %}
    {# List business javascript #}
    {% set businessContainerId = "business-list" %}
    {% set items = product.businesses %}
    {% set objectId = product.getId %}
    {% include 'Business/list.businesses.js.tpl' %}
{% endif %}
{# Attributes #}
{% if SETTING.s(REQUEST.vs(0) ~ '_allow_select_attribute', 1) %}
    {% include 'Attribute/form.input.js.tpl' %}
{% endif %}
{# Tier pricing #}
{% if SETTING.s(REQUEST.vs(0)~'_use_tier_price',0) %}
    {% include 'Product/TierPrice/js.tpl' %}
{% endif %}
{# Related products #}
{% include 'Product/form.tab.related.js.tpl' %}
{# Ajax modal #}
{% include 'partials/ajax.modal.tpl' %}
{% if SETTING.s(REQUEST.vs(0) ~ '_show_content', 0) or SETTING.s(REQUEST.vs(0) ~ '_allow_select_attribute', 0) %}
{% include 'partials/rte.tpl' %}
{% endif %}
{% include 'File/Input/container.js.tpl' %}
{% include 'partials/daterange.picker.tpl' %}
{% if SETTING.s(REQUEST.vs(0) ~ '_show_tags', 0) %}
    {% include 'Tag/input.js.tpl' %}
{% endif %}
<script type="text/javascript">
$(document).ready(function() {
    // Initialize for special price start and end date
    initDateRangePicker($(".special-container"),$('.special-picker'));
    // For numeric
    $('#frm-product').submit(function(){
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

    $('#has-weight').change(function(){
        if($(this).val()==0) {
            $('#weight').prop('disabled',true);
        }
        else {
            $('#weight').prop('disabled',false);
        }
    });
    $.ajaxSetup({ async: false });
    $("#frm-product").validate({
        rules: {
            title: {
                required: true
            },
            sku: {
                required: true,
                remote: "{{ MODULE_URL }}checksku/{{ product.getId }}"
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
{# for unit suggestion #}
{% if SETTING.s(REQUEST.vs(0) ~ '_unit', 0) %}
$vsAdmin.makeSelectOnEnter();
var $unitSearchData = {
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
    $vsAdmin.selectSearch($unitSearchData);
});
{% endif %}
</script>
{% if SETTING.s(REQUEST.vs(0)~'_use_location', 0) %}
    {% include 'Location/parent.input.js.tpl' %}
{% endif %}
{% if not product.getId %}
	{% include 'partials/slug.tpl' %}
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
{% endif %}
