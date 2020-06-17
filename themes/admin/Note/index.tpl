{% extends 'layout.tpl' %}
{% block header %}{% lang note_index_header = 'Ghi chú' %}{% endblock %}
{% block body %}
<div class="col-md-4">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang note_list = 'Danh mục' %}</h3>
        </div>
        <div class="box-body">
            <form id="frm-add-list" action="{{ MODULE_URL }}savegroup" method="post">
            <div class="form-group">
                <div class="input-group">
                    <input name="name" type="text" class="form-control" placeholder="{% lang note_list_placeholder = 'Nhập tên danh mục' %}">
                    <div class="input-group-btn">
                        <button type="submit" class="btn btn-primary">{% lang global_btn_add ="Thêm" %}</button>
                    </div>
                </div>
            </div>
            </form>
            <ul id="note-list" class="list-group">
                {% include 'Note/list.tpl' %}
            </ul>
        </div>
        <div class="box-footer"></div>
    </div>
</div>
<div id="notes" class="col-md-8">
    {% include 'Note/form.tpl' %}
    {% include 'Note/notes.tpl' %}
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/modal.confirm.tpl' %}
<script src="{{ VENDOR_THEME_URL }}tinymce/tinymce.min.js"></script>
<script>
tinymce.init({ selector: 'textarea.vcms-note', menubar: false, statusbar: false });
$('#frm-add-list').submit(function(e) {
    $.post($(this).attr('action'),$(this).serialize())
    .done(function(data){
        if(data.status==true) {
            $('#note-list').append(data.html);
            return;
        }

        notie.alert(3, data.message, 3 );
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus, 3 );
    });
    e.preventDefault();
});
</script>
{% endblock %}
