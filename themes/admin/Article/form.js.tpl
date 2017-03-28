{% if SETTING.s(REQUEST.vs(0) ~ '_allow_select_attribute', 1) %}
    {% include 'Attribute/form.input.js.tpl' %}
{% endif %}

{% set catprefix = 'articles_' %}
{% include 'Category/checklist.js.tpl' %}

{% if SETTING.s(REQUEST.vs(0)~'_has_related_article',0) %}
    {% include 'partials/ajax.modal.tpl'%}
    {# List articles javascript #}
    {% set articleContainerId = "article-list" %}
    {% include 'Article/list.articles.js.tpl' %}

<script type="text/javascript">
$('#article-list').on('click','.remove-article',function(){
    var $articleItem = $(this).parents('.article-item');
    {% if product.getId %}
    var $url = "{{ BASE_URL }}{{ BASE_ADMIN }}?vs=article/deleterelated/{{ product.getId }}";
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
});
</script>
{% endif %}

{% if SETTING.s(REQUEST.vs(0)~'_has_related_product',0) %}
    {% include 'partials/ajax.modal.tpl'%}
    {# List products javascript #}
    {% set productContainerId = "product-list" %}
    {% include 'Product/list.products.js.tpl' %}

<script type="text/javascript">
$('#product-list').on('click','.remove-product',function(){
    var $articleItem = $(this).parents('.product-item');
    {% if data.getId %}
    var $url = "{{ BASE_URL }}{{ BASE_ADMIN }}?vs=product/deleterelated/{{ data.getId }}";
    var $productId = $(this).data('id');
    $.get($url, { product_id: $productId, type: 'Article' })
    .done(function(data){
        if(data.status == false) notie.alert(3, data.message, 3);
        else $productItem.remove();
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
    {% else %} $productItem.remove();
    {% endif %}
});
</script>
{% endif %}

{% include 'partials/filer.tpl' %}
{% include 'partials/rte.tpl' %}
{% if SETTING.s(REQUEST.vs(0) ~ '_show_tags', 1) %}
    {% include 'Tag/input.js.tpl' %}
{% endif %}
<script src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js" type="text/javascript"></script>
<script src="{{ VENDOR_THEME_URL }}bootstrap-number-input/bootstrap-number-input.js" type="text/javascript"></script>
<script type="text/javascript">
$(document).ready(function(){
    $('.ch-count').keyup(function(){console.log('here');
        var $id = $(this).attr('id');
        var $maxLength = $(this).data('max-length');
        var $length = $(this).val().length;
        var $counter = $('#'+$id+'_count');
        $counter.text($length);
        if($length > $maxLength) {
            $counter.removeClass('text-green');
            $counter.addClass('text-red');
        }
        else {
            $counter.removeClass('text-red');
            $counter.addClass('text-green');
        }
    });
    $('#date_choose').change(function() {
        if($(this).is(':checked')) {
            $('#datepicker').focus();
        }
    });
    $('#order').bootstrapNumber();
    $("#sticker").sticky({topSpacing: 60, zIndex: 999});
});
</script>
{% include 'partials/date.picker.tpl' %}
{% include 'partials/time.picker.tpl' %}
{% if not edit %}
{% include 'partials/slug.tpl' %}
{% endif %}
