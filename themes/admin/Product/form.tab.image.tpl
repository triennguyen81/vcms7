{% if SETTING.s(REQUEST.vs(0) ~ '_show_image', 1) %}
<div id="product_images" class="tab-pane">
    {% set showFileResponsive = SETTING.s(REQUEST.vs(0) ~ '_show_file_image_responsive' , '1') %}
    {% include 'File/data.tpl' %}
</div>
{% endif %}
