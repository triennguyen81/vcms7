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
<div class="col-md-8">
    {% include 'Language/quicksearch.tpl' %}
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang language_current_list = "Danh Sách Ngôn Ngữ" %}</h3>
        </div>
        <div class="box-body no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                <th>{% lang language_name %}</th>
                <th>{% lang language_code %}</th>
                <th>{% lang language_native %}</th>
                {% if ADMIN.isRoot %}<th>{% lang language_imex = "Export/Import" %}</th>{% endif %}
                {% hasperm 'language/edit' %}
                    <th><hasperm>{% lang language_status %}</hasperm></th>
                {% endperm %}
                <th style="width: 90px">{% lang language_view_admin_action = "Xem Admin" %}</th>
                <th style="width: 90px">{% lang language_view_public_action = "Xem Public" %}</th>
                {% hasperm 'language/edit' %}<th style="width: 40px"><hasperm>{% lang language_edit_action = "Sửa" %}</hasperm></th>{% endperm %}
                {% hasperm 'language/delete' %}<th style="width: 40px"><hasperm>{% lang language_delete_action = "Xoá" %}</hasperm></th>{% endperm %}
            </tr>
            {% for language in languages %}
                {% if language.getStatus or ADMIN.hasPermission('language/setstatus') %}
                <tr>
                    <td><a title="{% lang noedit language_view_public_title = "Xem và chỉnh sủa ngôn ngữ Public" %}" href="{{ MODULE_URL }}viewpublic/{{ language.getId() }}">{{ language.getName }}</a></td>
                    <td>{{ language.getCode }}</td>
                    <td>{{ language.getNative }}</td>
                    {% if ADMIN.isRoot %}<td><a href="{{ MODULE_URL }}export/{{ language.getId }}"><i class="fa fa-2x fa-arrow-circle-up text-green"></i></a> &nbsp;
                    <a data-id="{{ language.getId }}" data-name="{{ language.getName }}" data-toggle="modal" data-target="#modal-import" href="#"><i class="fa fa-2x fa-arrow-circle-down text-green"></i></a></td>{% endif %}
                    {% hasperm 'nolock' 'language/edit' %}
                        <td id="td-{{ language.getId }}"><hasperm>{% if language.getStatus %}<a href="javascript:setStatus({{ language.getId }},'disable')" title="{% lang noedit global_btn_active = "Trạng thái đang bật, bấm vào đây để TẮT" %}"><i class="fa fa-2x fa-toggle-on">
                        {% else %}<a href="javascript:setStatus({{ language.getId }},'enable')" title="{% lang noedit global_btn_disable = "Trạng thái đang tắt, bấm vào đây để BẬT" %}"><i class="fa fa-2x fa-toggle-off">{% endif %}</i></a></hasperm></td>
                    {% endperm %}
                    <td class="text-center"><a title="{% lang noedit language_view_admin_title = "Xem và chỉnh sủa ngôn ngữ Admin" %}" href="{{ MODULE_URL }}viewadmin/{{ language.getId() }}"><i class="fa fa-2x fa-bars">&nbsp;</i></a></td>
                    <td class="text-center"><a title="{% lang noedit language_view_public_title = "Xem và chỉnh sủa ngôn ngữ Public" %}" href="{{ MODULE_URL }}viewpublic/{{ language.getId() }}"><i class="text-green fa fa-2x fa-bars">&nbsp;</i></a></td>
                    {% hasperm 'nolock' 'language/edit' %}<td><hasperm><a href="{{ MODULE_URL }}edit/{{ language.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></hasperm></td>{% endperm %}
                    {% hasperm 'nolock' 'language/delete' %}<td><hasperm><a href="{{ MODULE_URL }}delete/{{ language.getId }}"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></hasperm></td>{% endperm %}
                </tr>
                {% endif %}
            {% endfor %}
        </div>
    </div>
</div>
<form enctype="multipart/form-data" id="frm-import" action="{{ MODULE_URL }}import" method="post">
<input id="import-id" type="hidden" name="language_id" value="" />
<div id="modal-import" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">{% lang language_import_header = "Nạp dữ liệu cho ngôn ngữ" %}: <b id="h4-name"></b></h4>
      </div>
      <div class="modal-body">
        <p>{% lang language_import_desc = "Bạn đang sử dụng chức năng nạp dữ liệu ngôn ngữ thông qua file XML. Vui lòng chọn chính xác và hiểu các tuỳ chọn dưới đây để <b>tránh thất thoát dữ liệu</b>." %}</p>
        <div class="form-group">
            <label>{% lang language_import_file = "Chọn file nạp dữ liệu" %}</label>
            <input id="import-file" name="import_file" class="form-control" type="file" />
            <p class="help-block">{% lang language_import_file_help = "Chỉ chấp nhập file với định dạng XML" %}. <b id="file-msg" class="text-red"></b></p>
        </div>
        <div class="form-group">
            <label>{% lang language_import_type = "Kiểu nạp dữ liệu" %}</label>
            <div class="col-md-12">
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="import_type" value="0" /> {% lang language_import_type_new = "Nạp mới hoàn toàn" %}
                        <p class="help-block">{% lang language_import_type_new_help = "Tất cả dữ liệu cũ sẽ bị xoá và nạp dữ liệu mới theo file" %}</p>
                    </label>
                </div>
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="import_type" value="1" checked /> {% lang language_import_type_change = "Thay dữ liệu mới" %}
                        <p class="help-block">{% lang language_import_type_change_help = "Dữ liệu cũ được giữ, dữ liệu trùng lặp thay mới bằng dữ liệu từ file" %}</p>
                    </label>
                </div>
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="import_type" value="2" /> {% lang language_import_type_add = "Giữ dữ liệu cũ" %}
                        <p class="help-block">{% lang language_import_type_help = "Giữ dữ liệu cũ, dữ liệu trùng lặp từ file sẽ không được nạp" %}</p>
                    </label>
                </div>
            </div>
        </div>
        <div class="form-group">
            <label>{% lang language_import_langtype = "Loại ngôn ngữ" %}</label>
            <div class="col-md-12">
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="language_type" value="0" checked /> {% lang language_import_langtype_both = "Cả hai" %}
                    </label>
                </div>
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="language_type" value="1" /> {% lang language_import_langtype_admin = "Chỉ Admin" %}
                    </label>
                </div>
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="language_type" value="2" /> {% lang language_import_langtype_public = "Chỉ Public" %}
                    </label>
                </div>
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">{% lang language_cancel_btn = "Bỏ qua" %}</button>
        <button type="submit" class="btn btn-primary">{% lang language_import_btn = "Nạp dữ liệu" %}</a>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
</form>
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
        $('#file-msg').html("{% lang language_import_file_empty = "Bạn chưa chọn file nào để upload" %}");
        return false;
    }
});
</script>
{% endblock %}
