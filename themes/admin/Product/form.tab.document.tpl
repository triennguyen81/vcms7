{% if SETTING.s(REQUEST.vs(0) ~ '_fileinput_show_document', 0) %}
<div id="product_documents" class="tab-pane">
    {% fileinput REQUEST.vs(0) = article.getId group = 'document'  %}
</div>
{% endif %}
