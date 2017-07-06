{% if SETTING.s(REQUEST.vs(0) ~ '_show_image_by_tab', 0)
and SETTING.s(REQUEST.vs(0) ~ '_show_image', 1) %}
<div id="article-images" class="tab-pane">
    {% include 'File/data.tpl' %}
</div>
{% endif %}
