{% if SETTING.s(REQUEST.vs(0) ~ '_show_document', 0) %}
<div id="product_documents" class="tab-pane">
    {% set fileObjectType = 'product_doc' %}
    {% set fileSettingGroup = REQUEST.vs(0) ~ '_docs' %}
    {% set listFiles = listProductDocs %}
    {% set showFileResponsive = SETTING.s(REQUEST.vs(0) ~ '_show_file_document_responsive' , '1') %}
    {% include 'File/data.tpl' %}
</div>
{% endif %}
