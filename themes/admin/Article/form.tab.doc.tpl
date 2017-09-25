{% if SETTING.s(REQUEST.vs(0) ~ '_show_docs_by_tab', 0) %}
<div id="article-documents" class="tab-pane">
    {% fileinput REQUEST.vs(0) = article.getId group = 'document'  %}
</div>
{% endif %}
