{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('attribute_group_index_header',"Quản Lý Nhóm Thuộc Tính") }} {% endblock %}
{% block custom_css %}
<style type="text/css">
.group-item {
    border: 1px solid #ccc;
    padding: 5px;
    margin-left: 10px;
    margin-bottom: 10px;
    background: #f1f1f1;
}
</style>
{% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="box box-info">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang attribute_group_list = 'Danh sách nhóm thuộc tính' %}</h3>
            <div class="pull-right">
                <a href="{{ MODULE_URL }}addgroup" class="btn btn-primary" title="{% lang attribute_group_add = 'Thêm nhóm thuộc tính' %}">
                    <i class="fa fa-plus"></i> {% lang attribute_group_add = 'Thêm nhóm thuộc tính' %}
                </a>
            </div>
            <div class="clearfix"></div>
        </div><!-- .box-header -->
        <form id="form_multi_update_attribute_group" action="{{ MODULE_URL }}MultiUpdateGroup" method="post">
        <div class="box-body">
            {% for group in groups %}
            <div class="col-md-3 group-item">
                <label><a id="attribute_groups_title" data-pk="{{ group.getId }}" data-value="{{ group.getTitle }}" data-type="text" data-url="{{ MODULE_URL }}updateField" href="javascript:void(0);" class="editableText">{{ group.getTitle }}</a></label>
                <div class="pull-right">
                    <a href="{{ MODULE_URL }}editgroup/{{ group.getId }}" type="button" class="btn btn-xs btn-info"><i class="fa fa-edit"></i></a>
                    <a href="#" title="{% lang noedit attribute_group_delete_btn = "Xoá nhóm thuộc tính này" %}" data-objact="deletegroup" data-objname="{{ group.getTitle }}" data-objid="{{ group.getId }}" data-toggle="modal" data-target="#modal-confirm" class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></a>
                </div>
            </div>
            {% endfor %}
        </div><!-- .box-body -->
        </form>
        <div class="box-footer">
        </div>
    </div><!-- .box -->
    </div>
{% endblock %}
{% block custom_js %}
{% include 'Tag/taginput_js.tpl' %}
{% include 'partials/filer.tpl' %}
{% include 'partials/setStatus.tpl' %}
{% include 'partials/editable.tpl' %}
{% include 'partials/confirm.tpl' %}
{% endblock custom_js %}
