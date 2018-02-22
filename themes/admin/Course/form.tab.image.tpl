{% if SETTING.s(REQUEST.vs(0) ~ '_show_image_by_tab', 0) %}
<div id="article-images" class="tab-pane">
    {% fileinput REQUEST.vs(0) = article.getId group = 'image'  %}
</div>
{% endif %}
