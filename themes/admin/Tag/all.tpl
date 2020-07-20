{% extends 'layout.tpl' %}
{% block header %}{% lang tag_index_header = "Quản lý thẻ nội dung" %} {% endblock %}
{% block body %}
{% if ADMIN.hasPermission('tag/index') %}
<div class="col-md-4">
    <form action="{{ MODULE_URL }}save/{{ tag.getId }}" method="post">
    <div class="box box-info">
        <div class="box-header with-border">
            {% if not tag.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">{% if not edit %}{% lang tag_create = "Tạo Thẻ mới" %}
                {% else %}{% lang tag_edit = "Chỉnh Sửa Thẻ: " %}<b>{{ tag.getName }}</b>{% endif %}
            </h3>
        </div>
        <div class="box-body">
            <div class="form-group">
                <label>{% lang tag_name = "Tên thẻ" %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                <input type="text" class="form-control inputSlug" name="name" value="{{ tag.getName }}" />
            </div>
            <div class="form-group">
                <label>{% lang tag_slug = "Slug" %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                <input type="text" class="form-control returnSlug" name="slug" value="{{ tag.getSlug }}" />
                <p class="help-block">{% lang tag_slug_help = "Slug hiển thị trên đường dẫn URL khi xem nội dung tag. Ví dụ: tag-name." %}</p>
            </div>
            <div class="form-group">
                <label for="tags_description">{% lang tag_description = 'Mô tả' %}</label>
                <textarea rows="3" class="vcms-rte form-control" id="tags_description" name="description">{{ tag.getDescription }}</textarea>
                <p class="help-block">{% lang tag_description_help = "Nội dung mô tả trên web, xuất hiện trên web cho người dùng." %}</p>
            </div>
            <div class="form-group">
                {% fileinput REQUEST.vs(0) = tag.getId group = 'image'  %}
            </div>
            {% if SETTING.s('tag_allow_select_attribute', 0) %}
                {% include 'Tag/attribute.tpl' %}
            {% endif %}
            <div class="form-group">
                <label>{% lang tag_meta_title = "Thẻ HTML title" %}</label>
                <input type="text" class="form-control" name="title_tag" value="{{ tag.getTitleTag }}" />
                <p class="help-block">{% lang tag_title_help = "Thẻ tiêu đề (HTML title tag) hiển thị trên trình duyệt." %}</p>
            </div>
            <div class="form-group">
                <label for="tags_description">{% lang tag_meta_description = 'Meta description' %}</label>
                <textarea rows="3" class="form-control" id="tags_meta_description" name="meta_description">{{ tag.getMetaDescription }}</textarea>
                <p class="help-block">{% lang tag_meta_description_help = "Thẻ Meta description xuất hiện nội dung mô tả trên máy tìm kiếm." %}</p>
            </div>
        </div><!-- .box-body -->
        <div class="box-footer">
            <div class="pull-right btn-group">
                {% if not tag.getId %}<button type="reset" class="btn btn-default"><i class="fa fa-reply"></i> {% lang global_btn_cancel = "Bỏ qua" %}</button>
                {% else %}<a href="{{ MODULE_URL }}all" class="btn btn-default" title="{% lang noedit global_btn_cancel = "Bỏ qua" %}"><i class="fa fa-reply"></i> {% lang global_btn_cancel = "Bỏ qua" %}</a>{% endif %}
                <button type="submit" name="submit" class="btn btn-primary">
                    <i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}
                </button>
            </div>
        </div><!-- .box-footer -->
    </div>
    </form>
</div>
{% endif %}
<div class="col-md-8">
    {% include 'Tag/list.tpl' %}
</div>
{% endblock %}

{% block custom_js %}
{% include 'File/Input/container.js.tpl' %}

{% if SETTING.s('tag_allow_select_attribute', 0) %}
    {% include 'Tag/attribute.js.tpl' %}
{% endif %}

{% include 'partials/modal.confirm.tpl' %}
{% include 'partials/editable.tpl' %}
{% if not edit %}
{% include 'partials/slug.tpl' %}
{% endif %}
<script>
$vsAdmin.initCheckAll('#form_multi_update_tags', '#chkAllTags', '.chkTag');
</script>
{% endblock %}
