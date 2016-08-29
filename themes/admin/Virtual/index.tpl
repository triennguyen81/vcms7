{% extends 'layout.tpl' %}
{% block header %}{% lang virtual_index_header = "Quản lý module ảo" %} {% endblock %}
{% block body %}
    {% include 'Virtual/form.tpl' %}
    {% include 'Virtual/list.tpl' %}
{% endblock %}
{% block custom_js %}
{% include 'partials/editable.tpl' %}
{% include 'partials/setStatus.tpl' %}
<script type="text/javascript">
$('#frm-import').submit(function(){
    if($('#import-file').val()=='') {
        $('#file-msg').html("{% lang language_import_file_empty = "Bạn chưa chọn file nào để upload" %}");
        return false;
    }
});
</script>
{% endblock %}
