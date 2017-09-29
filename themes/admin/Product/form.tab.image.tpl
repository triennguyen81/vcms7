{% if SETTING.s(REQUEST.vs(0) ~ '_fileinput_show_image', 1) %}
<div id="product_images" class="tab-pane active">
    {% fileinput REQUEST.vs(0) = product.getId group = 'image'  %}
</div>
{% endif %}
