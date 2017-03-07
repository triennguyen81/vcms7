{% extends 'layout.tpl' %}
{% block header %}{% lang language_index_header = "Quản lý ngôn ngữ" %} {% endblock %}
{% block body %}
{% if not edit %}
    {% hasperm 'language/add' %}
        {% include 'Language/form.tpl' %}
    {% endperm %}
{% else %}
    {% hasperm 'language/edit' %}
        {% include 'Language/form.tpl' %}
    {% endperm %}
{% endif %}
<<<<<<< HEAD
{% include 'Language/list.tpl' %}
=======
    {% include 'Language/list.tpl' %}
    {% include 'Language/form.import.tpl' %}
>>>>>>> c60b5721b131a885fd3d1f54591d74381fd81666
{% endblock %}
{% block custom_js %}
{% include 'partials/setStatus.tpl' %}
<script type="text/javascript">
$('#modal-import').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget) // Button that triggered the modal
    var id = button.data('id') // Extract info from data-* attributes
    var name = button.data('name')
    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
    var modal = $(this)
    modal.find('#h4-name').text(name)
    $('#import-id').val(id)
});
$('#frm-import').submit(function(){
    if($('#import-file').val()=='') {
        $('#file-msg').html("{% lang noedit language_import_file_empty = "Bạn chưa chọn file nào để upload" %}");
        return false;
    }
});
</script>
{% endblock %}
