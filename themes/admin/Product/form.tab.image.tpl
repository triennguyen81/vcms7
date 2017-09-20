{% if SETTING.s(REQUEST.vs(0) ~ '_fileinput_show_image', 1) %}
<div id="product_images" class="tab-pane">
    {% fileinput REQUEST.vs(0) = product.getId group = 'image'  %}
</div>
{% endif %}
