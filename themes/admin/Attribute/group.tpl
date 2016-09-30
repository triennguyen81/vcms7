{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('attribute_group_index_header',"Quản Lý Nhóm Thuộc Tính") }} {% endblock %}

{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}treegrid/jquery.treegrid.css">
{% endblock %}

{% block body %}
<div class="col-md-4">
    <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}savegroup/{{ group.getId }}" method="post" enctype="multipart/form-data">
    <div class="box box-info">
        <div class="box-header with-border">
            {% if not group.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not group.getId %}<b>{% lang attribute_create_title_group = 'Tạo nhóm thuộc tính mới' %}</b>
                {% else %}{% lang attribute_edit_title_group = 'Chỉnh sửa nhóm thuộc tính: ' %} <b>{{ group.getTitle }}</b>{% endif %}
            </h3>
            <div class="clearfix"></div>
        </div>
        <div class="box-body">
            <div class="form-group">
                <label for="attribute_title">{% lang attribute_title = 'Tiêu đề' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                <input type="text" class="form-control inputSlug" name="attribute_groups_title" value="{{ group.getTitle }}">
            </div>
            <div class="form-group">
                <label for="group_parent">{% lang attribute_group_select_parent = 'Chọn nhóm cha' %}</label>
                <select name="attribute_groups_parent_id" class="form-control" id="group_parent">
                    <option value="0">--- {% lang attribute_group_root = 'Nhóm gốc' %} ---</option>
                    {% for gId,g in list %}
                        {% if g.getParentId == 0 %}
                            <option value="{{ g.getId }}"{{ group.getParentId == g.getId ? ' selected="selected"' }}>
                                {{ g.getTitle }}
                            </option>
                        {% endif %}
                    {% endfor %}
                </select>
            </div>
            <div class="form-group">
                <label>{% lang attribute_group_select_attribute = 'Chọn thuộc tính' %}</label>
                <select name="attribute_ids[]" class="form-control select2" multiple="multiple">
                {% for attr in listAttributes %}
                    <option value="{{ attr.getId }}"{{ listData[attr.getId] ? ' selected="selected"' }}>
                        {{ attr.getTitle }}
                    </option>
                {% endfor %}
                </select>
            </div>
            <div id="select-modules" class="form-group"{{ group.getParentId ? ' style="display: none;"' }}>
                <label>{% lang attribute_group_select_module = 'Chọn module' %}</label>
                <select name="attribute_group_modules[]" class="form-control select2" multiple="multiple" style="width: 100%">
                {% for mod in listModules %}
                    <option value="{{ mod.getClass }}"{{ mod.getClass in attributeGroupModules ? ' selected="selected"' }}>
                        {{ mod.getTitle }}
                    </option>
                {% endfor %}
                {% for mod in listVirtuals %}
                    <option value="{{ mod.getClass }}"{{ mod.getClass in attributeGroupModules ? ' selected="selected"' }}>
                        {{ mod.getName }}
                    </option>
                {% endfor %}
                </select>
            </div>
            <div class="form-group">
                <label class="no-margin">{% lang global_status = "Trạng thái" %}</label>
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="attribute_groups_status" value="1"{{ group.getStatus or group.getStatus is not defined ? 'checked="checked"' }} class="minimal" /> {% lang global_enable = "Kích hoạt" %}
                    </label>
                </div>
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="attribute_groups_status" value="0"{{ group.getStatus is defined and group.getStatus == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_disable = "Vô hiệu hóa" %}
                    </label>
                </div>
            </div>
        </div><!-- .box-body -->
        <div class="box-footer">
            <button type="submit" class="btn btn-primary">{% lang attribute_save = 'Lưu' %}</button>
            {% if group.getId %}
                <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL }}group'">{% lang attribute_cancel = 'Bỏ qua' %}</button>
            {% endif %}
        </div><!-- .box-footer-->
    </div><!-- .box-info -->
    </form>
</div>
<div class="col-md-8">
    <div class="box box-info">
        <div class="box-header">
            {#<form action="{{ MODULE_URL }}searchgroup" method="post" class="pull-left form-inline">
                <input id="search_title" name="kw" type="text" class="form-control" placeholder="{% lang noedit attribute_search_title_placeholder = 'Nhập vào tiêu đề' %}" value="{{ searchKeyword }}" />

                <div class="input-group">
                    <span class="input-group-btn">
                        <button type="submit" class="btn btn-default">
                            <i class="fa fa-search"></i> {% lang global_search = 'Tìm' %}
                        </button>
                    </span>
                </div>
            </form>

            <div class="pull-right">
                <a href="{{ MODULE_URL }}addgroup" class="btn btn-primary" title="{% lang attribute_group_add = 'Thêm nhóm thuộc tính' %}">
                    <i class="fa fa-plus"></i> {% lang attribute_group_add = 'Thêm nhóm thuộc tính' %}
                </a>
            </div>#}

            <div class="clearfix"></div>
        </div><!-- .box-header -->
        <form id="form_multi_update_attribute_group" action="{{ MODULE_URL }}MultiUpdateGroup" method="post">
        <div class="box-body table-responsive no-padding">
            <table id="treetable" class="table table-hover tree">
                <tr>
                    {% hasperm 'attribute/edit' %}
                    <th style="width: 120px">
                        <div id="sticker" class="input-group">
                            <span class="input-group-addon">
                                <input id="chkAllAttribute" name="chkAll" class="minimal" type="checkbox">
                            </span>
                            <span class="input-group-btn">
                                <button name="action_multi_change_order" class="btn btn-info" type="submit" value="1" title="{% lang noedit global_button_order_title = 'Cập nhật thứ tự' %}"><i class="fa fa-save"></i></button>
                                <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_button_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i></button>
                            </span>
                        </div>
                    </th>
                    {% endperm %}
                    <th>{% lang attribute_title = 'Tiêu đề' %}</th>
                    {% hasperm 'attribute/edit' %}
                    <th style="width: 100px">{% lang global_order = 'Thứ tự' %}</th>
                    <th style="width: 80px">{% lang attribute_status = 'Trạng thái' %}</th>
                    <th style="width: 40px">{% lang attribute_edit = 'Sửa' %}</th>
                    {% endperm %}
                    {% hasperm 'attribute/delete' %}
                    <th style="width: 40px">{% lang attribute_delete = 'Xoá' %}</th>
                    {% endperm %}
                </tr>
                {% for k1,g1 in list %}
                    {% if g1.getParentId == 0 %}
                        {% set item,default = g1,loop.first %}
                        {% include 'Attribute/group_item.tpl' %}

                        {% for g2 in list %}
                            {% if g2.getParentId == g1.getId %}
                                {% set item,default = g2,loop.first %}
                                {% include 'Attribute/group_item.tpl' %}
                            {% endif %}
                        {% endfor %}
                    {% endif %}
                {% endfor %}
            </table>
        </div><!-- .box-body -->
        </form>
        <div class="box-footer">
            {% include 'partials/paging.tpl' %}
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
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}treegrid/jquery.treegrid.min.js"></script>
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}treegrid/jquery.treegrid.bootstrap3.js"></script>
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    $('.tree').treegrid();

    initCheckAll('#form_multi_update_attribute_group', '#chkAllAttribute', '.chkAttribute');

    $("#sticker").sticky({topSpacing: 60, zIndex: 999});

    $('#group_parent').change(function(){
        var groupParent = $(this).val();

        if (groupParent == 0) {
            $('#select-modules').show();
        } else {
            $('#select-modules').hide();
        }
    });
});
</script>
{% endblock custom_js %}
