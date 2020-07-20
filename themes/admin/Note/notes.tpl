<div class="box box-success">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang note_list_items = 'Danh sách ghi chú' %}</h3>
        </div>
        <div class="box-body list-group">
            {% for note in notes %}
            {% set noteContent = STRING.htmlDecode((note.getContent|raw)|striptags) %}
            <div class="list-group-item">
                <div class="pull-right btn-group">
                    <button title="Xem chi tiết ghi chú này" class="btn btn-xs btn-info" data-toggle="lightbox" data-remote="{{ MODULE_URL }}detail/{{ note.getId }}" data-title="{% lang note_detail_title = 'Nội dung ghi chú' %}: {{ note.getCreatedAt|date('d/m/Y H:i') }}" data-width="600"><i class="fa fa-sticky-note"></i></button>
                    <a title="Xóa ghi chú này" class="btn btn-xs btn-danger" data-name="{{ STRING.safeTruncate(noteContent,50) }}" data-url="{{ MODULE_URL }}delete/{{ note.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="fa fa-close"></i></a>
                </div>
                {{ STRING.safeTruncate(noteContent,100) }}
                <div class="clearfix"></div>
            </div>
            {% endfor %}
        </div>
        <div class="box-footer"></div>
</div>
