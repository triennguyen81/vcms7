{% if SETTING.s(REQUEST.vs(0) ~ '_show_docs_by_tab', 0)
and SETTING.s(REQUEST.vs(0) ~ '_show_docs', 0) %}
<div id="article-documents" class="tab-pane">
    {% set fileObjectType = 'article_docs' %}
    {% set fileSettingGroup = REQUEST.vs(0) ~ '_docs' %}
    {% set listFiles = listArticleDocs %}
    {% include 'File/data.tpl' %}
</div>
{% endif %}
