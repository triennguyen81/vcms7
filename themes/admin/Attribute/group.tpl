{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('attribute_group_index_header',"Quản Lý Nhóm Thuộc Tính") }} {% endblock %}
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
                <label>{% lang attribute_group_select_attribute = 'Chọn thuộc tính' %}</label>
                <select name="attribute_ids[]" class="form-control select2" multiple="multiple">
                {% for attr in listAttributes %}
                    <option value="{{ attr.getId }}"{{ listData[attr.getId] ? ' selected="selected"' }}>
                        {{ attr.getTitle }}
                    </option>
                {% endfor %}
                </select>
            </div>
            <div class="form-group">
                <label>{% lang attribute_group_select_module = 'Chọn module' %}</label>
                <select name="attribute_group_modules[]" class="form-control select2" multiple="multiple">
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
            <table id="treetable" class="table table-hover">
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
                    <th>ID</th>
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
                {% for key, row in list %}
                    <tr>
                        {% hasperm 'nolock' 'attribute/edit' %}
                        <td>
                            <input name="chkId[]" class="minimal chkAttribute" type="checkbox" value="{{ row.getId }}">
                        </td>
                        {% endperm %}
                        <td>{{ row.getId }}</td>
                        <td><a href="#" id="attribute_groups_title" class="editableText" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getTitle }}" data-url="{{ MODULE_URL }}UpdateGroupField" href="javascript:;">{{ row.getTitle }}</a></td>
                        {% hasperm 'nolock' 'attribute/edit' %}
                        <td>
                            {% if loop.first %}
                                <p>
                                    <span class="label label-primary">{% lang global_default = 'Mặc định' %}</span>
                                </p>
                            {% endif %}
                            <input name="chkOrder[]" type="text" class="form-control" value="{{ row.getOrder }}" />
                            <input name="hdId[]" type="hidden" class="form-control" value="{{ row.getId }}" />
                        </td>
                        <td id="td-{{ row.getId }}">
                            {% if row.getStatus %}
                            <a href="javascript:setStatus({{ row.getId }},'disable')" title="{% lang noedit global_btn_active = 'Trạng thái đang bật, bấm vào đây để TẮT' %}"><i class="fa fa-2x fa-toggle-on"></i></a>
                            {% else %}
                            <a href="javascript:setStatus({{ row.getId }},'enable')" title="{% lang noedit global_btn_disable = 'Trạng thái đang tắt, bấm vào đây để BẬT' %}"><i class="fa fa-2x fa-toggle-off"></i></a>
                            {% endif %}
                        </td>
                        <td><a href="{{ MODULE_URL }}editgroup/{{ row.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                        {% endperm %}
                        {% hasperm 'nolock' 'attribute/delete' %}
                        <td><a data-objact="deleteGroup" data-objname="{{ row.getTitle }}" data-objid="{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                        {% endperm %}
                    </tr>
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
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript">
jQuery(function ($) {
    $(document).ready(function() {
        initCheckAll('#form_multi_update_attribute_group', '#chkAllAttribute', '.chkAttribute');

        $("#sticker").sticky({topSpacing: 60, zIndex: 999});
    });
});

</script>
{% endblock custom_js %}
