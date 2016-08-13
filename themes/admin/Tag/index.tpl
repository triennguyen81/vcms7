{% extends 'layout.tpl' %}
{% block header %}{% lang tag_index_header = "Quản lý thẻ nội dung" %} {% endblock %}
{% block body %}
{% if ADMIN.hasPermission('tag/index') %}
<div class="col-md-4">
    <form action="{{ MODULE_URL }}{% if not edit %}index{% else %}edit{% endif %}" method="post">
    <div class="box box-info">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">{% if not edit %}{% lang tag_create = "Tạo Thẻ mới" %}
                {% else %}{% lang tag_edit = "Chỉnh Sửa Thẻ: " %}<b>{{ data.getName }}</b>{% endif %}
            </h3>
        </div>
        <div class="box-body">
            {% if data.getId %}<input type="hidden" name="tags_id" value="{{ data.getId }}" />{% endif %}
            <div class="form-group">
                <label>{% lang tag_name = "Tên thẻ" %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                <input type="text" class="form-control inputSlug" name="tags_name" value="{{ data.getName }}" />
            </div>
            <div class="form-group">
                <label>{% lang tag_slug = "Slug" %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                <input type="text" class="form-control returnSlug" name="tags_slug" value="{{ data.getSlug }}" />
                <p class="help-block">{% lang tag_slug_help = "Slug hiển thị trên đường dẫn URL khi xem nội dung tag. Ví dụ: tag-name." %}</p>
            </div>
            <div class="form-group">
                <label for="tags_description">{% lang tag_description = 'Mô tả' %}</label>
                <textarea rows="3" class="form-control" id="tags_description" name="tags_description">{{ data.getDescription }}</textarea>
                <p class="help-block">{% lang tag_description_help = "Nội dung mô tả trên web, xuất hiện trên web cho người dùng." %}</p>
            </div>
            <div class="form-group">
                <label>{% lang tag_meta_title = "Thẻ HTML title" %}</label>
                <input type="text" class="form-control" name="tags_meta_title" value="{{ data.getMetaTitle }}" />
                <p class="help-block">{% lang tag_title_help = "Thẻ tiêu đề (HTML title tag) hiển thị trên trình duyệt." %}</p>
            </div>
            <div class="form-group">
                <label for="tags_description">{% lang tag_meta_description = 'Meta description' %}</label>
                <textarea rows="3" class="form-control" id="tags_meta_description" name="tags_meta_description">{{ data.getMetaDescription }}</textarea>
                <p class="help-block">{% lang tag_meta_description_help = "Thẻ Meta description xuất hiện nội dung mô tả trên máy tìm kiếm." %}</p>
            </div>
        </div><!-- .box-body -->
        <div class="box-footer">
            <button type="submit" name="submit" class="btn btn-primary">
                {% if not edit %}{% lang tag_add_btn = "Thêm mới" %}
                {% else %}{% lang tag_edit_btn = "Sửa" %}{% endif %}
            </button>
            {% if not edit %}<button type="reset" class="btn btn-default pull-right">{% lang global_cancel_btn = "Bỏ qua" %}</button>
            {% else %}<a href="{{ MODULE_URL }}" class="btn btn-default pull-right" title="{% lang noedit global_cancel_button = "Bỏ qua" %}">{% lang global_cancel_button = "Bỏ qua" %}</a>{% endif %}
        </div><!-- .box-footer -->
    </div>
    </form>
</div>
{% endif %}
<div class="col-md-8">
    <form id="form_multi_update_tags" action="{{ MODULE_URL }}MultiUpdate" method="post">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang tag_current_list = "Danh sách Thẻ" %}</h3>
        </div>
        <div class="box-body table-responsive no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th style="width: 20px"><input id="chkAllTags" class="minimal" type="checkbox"></th>
                    <th>{% lang tag_name = "Tên thẻ" %}</th>
                    <th>{% lang tag_meta_title = "HTML Title" %}</th>
                    <th>{% lang tag_slug = "Slug" %}</th>
                    <th style="width: 40px">{% lang tag_edit_action = "Sửa" %}</th>
                    <th style="width: 40px">{% lang tag_delete_action = "Xoá" %}</th>
                </tr>
                {% for item in list %}
                <tr>
                    <td>
                        <input name="chkId[]" class="minimal chkTag" type="checkbox" value="{{ item.getId }}">
                    </td>
                    <td><b><a id="tags_name" data-value="{{ item.getName }}" data-url="{{ MODULE_URL }}updateField" data-type="text" data-pk="{{ item.getId }}" class="editableText" title="{% lang tag_description %}: {{ item.getDescription }}" href="#">{{ item.getName }}</a></b></td>
                    <td><a id="tags_meta_title" data-value="{{ item.getMetaTitle }}" data-url="{{ MODULE_URL }}updateField" data-type="text" data-pk="{{ item.getId }}" class="editableText" title="{% lang tag_meta_description %}: {{ item.getMetaDescription }}" href="#">{{ item.getMetaTitle }}</a></td>
                    <td><a id="tags_slug" data-value="{{ item.getSlug }}" data-url="{{ MODULE_URL }}updateField" data-type="text" data-pk="{{ item.getId }}" href="#" class="editableText"> {{ item.getSlug }}</a></td>
                    <td><a href="{{ MODULE_URL }}edit/{{ item.getId() }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                    <td><a data-objact="delete" data-objname="{{ item.getName }}" data-objid="{{ item.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                </tr>
                {% endfor %}
            </table>
        </div><!-- .box-body -->
        <div class="box-footer">
            <div class="btn-group">
                <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_button_delete_title = "Xóa hết các mục đã chọn" %}"><i class="fa fa-remove"></i> {% lang global_button_delete = "Xóa" %}</button>
            </div>
            {% include 'partials/paging.tpl' %}
        </div>
    </div><!-- .box-info -->
    </form>
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
{% include 'partials/editable.tpl' %}
{% if not edit %}
{% include 'partials/slug.tpl' %}
{% endif %}
<script type="text/javascript">
initCheckAll('#form_multi_update_tags', '#chkAllTags', '.chkTag');
</script>
{% endblock %}
