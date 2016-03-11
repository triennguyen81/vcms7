{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('menu_header',"Quản lý Menu") }}{% endblock %}
{% block body %}
{% if ADMIN.hasPermission('menu/index') %}
<div class="col-md-6">
    <div class="nav-tabs-custom">
        <ul class="nav nav-tabs">
            <li class="active"><a href="#tab_1" data-toggle="tab">{{ LANG.t('menu_choose_menu',"Chọn menu để chỉnh sửa") }}</a></li>
            <li><a href="#tab_2" data-toggle="tab">{{ LANG.t('menu_or_create_new',"Hoặc tạo menu mới") }}</a></li>
        </ul>
        <div class="tab-content">
            <div class="tab-pane active" id="tab_1">
                <div class="row">
                    <form id="frmch" name="frmch" role="form" action="{{ MODULE_URL }}choose" method="post">
                    <div class="col-sm-8">
                        <select class="form-control" name="menus_id">
                        {% for menu in menus %}
                            <option value="{{ menu.getId }}"{% if menu.getId == chosenid %} selected{% endif %}>{{ menu.getTitle }}</option>
                        {% endfor %}
                        </select>
                    </div>
                    <div class="col-sm-4">
                        <button type="submit" class="btn btn-primary">{{ LANG.t('menu_btn_choose','Chọn') }}</button>
                    </div>
                    </form>
                </div>
            </div>
            <div class="tab-pane" id="tab_2">
                <div class="row">
                    <div class="form-group">
                        <form id="frmam" name="frmam" role="form" class="form-horizontal" action="{{ MODULE_URL }}add" method="post">
                        <label class="col-sm-2 control-label" for="c_menus_title">{{ LANG.t('menu_title',"Tiêu đề") }}</label>
                        <div class="col-sm-3">
                            <input class="form-control" type="text" id="c_menus_title" name="menus_title" />
                        </div>
                        <label class="col-sm-2 control-label" for="c_menus_title">{{ LANG.t('menu_key',"Khoá") }}</label>
                        <div class="col-sm-3">
                            <input class="form-control" type="text" id="c_menus_key" name="menus_key" />
                        </div>
                        <div class="col-sm-2">
                            <button type="submit" class="btn btn-primary">{{ LANG.t('menu_btn_add','Thêm') }}</button>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Default box -->
    <div class="box">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not edit %}{{ LANG.t('menu_create_title',"Tạo Mục Menu Mới") }}
                {% else %}{{ LANG.t('menu_edit_title',"Chỉnh sửa Mục Menu: ") }} <b>{{ data.getTitle }}</b>{% endif %}
            </h3>
        </div>
        <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}{% if not edit %}index{%else%}edit{% endif %}" method="post">
            <div class="box-body">
                <div class="form-group">
                    <label for="menus_title">{{ LANG.t('menu_title','Tiêu đề') }} <small class="label bg-red">{{ LANG.t('menu_required', 'Bắt buộc') }}</small></label>
                    <input type="text" class="form-control" id="menus_title" name="menus_title" placeholder="" value="{{ data.getTitle }}">
                </div>
                <div class="form-group">
                    <label>{{ LANG.t('menu_parent_id',"Menu cha") }} <small class="label bg-red">{{ LANG.t('menu_required', 'Bắt buộc') }}</small></label>
                    <select class="form-control select2" id="menus_parent_id" name="menus_parent_id">
                        {% for key, row in list %}
                        <option value="{{ row.getId }}"{% if row.getId == data.getParentId %} selected{% endif %}>{{ row.getMenuTitle(levels[key]-1) }}</option>
                        {% endfor %}
                    </select>
                </div>
                <div class="form-group">
                    <label for="menus_key">{{ LANG.t('menu_key','Khóa') }}</label>
                    <input type="text" class="form-control" id="menus_key" name="menus_key" placeholder="" value="{{ data.getKey }}"/>
                </div>
                <div class="form-group">
                    <label for="menus_object_type">{{ LANG.t('menu_object_type','Loại đối tượng') }}</label>
                    <input type="text" class="form-control" id="menus_object_type" name="menus_object_type" placeholder="" value="{{ data.getObjectType }}"/>
                </div>
                <div class="form-group">
                    <label for="menus_item_id">{{ LANG.t('menu_item_id','Id đối tượng') }}</label>
                    <input type="text" class="form-control" id="menus_item_id" name="menus_item_id" placeholder="{{ data.getItemId }}"/>
                </div>
                <div class="form-group">
                    <label for="menus_display_level">{{ LANG.t('menu_display_level','Cấp hiển thị') }}</label>
                    <input type="text" class="form-control" id="menus_display_level" name="menus_display_level" placeholder="" value="{{ data.getDisplayLevel }}"/>
                </div>
                <div class="form-group">
                    <label for="menus_url">{{ LANG.t('menu_url','Link') }}</label>
                    <select class="form-control select2" id="menus_url" name="menus_url">
                        {% for key, row in paths %}
                        <option value="{{ row.getAlias }}"{% if row.getAlias == data.getUrl %} selected{% endif %}>{{ row.getAlias }}</option>
                        {% endfor %}
                    </select>
                </div>
                <div class="form-group">
                    <label for="menus_target">{{ LANG.t('menu_target','Cách mở') }}</label>
                    <select class="form-control select2" id="menus_target" name="menus_target">
                        <option value="2" {% if data.getTarget == 2 %} selected{% endif %}>{{ LANG.t('menu_self','Cùng trang') }}</option>
                        <option value="1" {% if data.getTarget == 1 %} selected{% endif %}>{{ LANG.t('menu_blank','Trang mới') }}</option>
                    </select>
                </div>
                <div class="row">
                    <div class="col-xs-4"><label>{{ LANG.t('menu_status','Trạng thái') }}</label>
                        <div class="checkbox">
                            <input type="hidden" name="menus_status" value="0">
                            <input type="checkbox" id="menus_status" name="menus_status" class="minimal" value="1" {% if not data or data.getStatus %} checked {% endif %}> {{ LANG.t('menu_active',"Kích hoạt") }}
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.box-body -->
            {% if data.getId %}<input type="hidden" id="menus_id" name="menus_id" value="{{ data.getId }}" />{% endif %}
            <div class="box-footer">
                <button type="submit" class="btn btn-primary">{{ LANG.t('menu_save','Lưu') }}</button>
                <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL }}'">{{ LANG.t('menu_cancel',"Bỏ qua") }}</button>
            </div>
            <!-- /.box-footer-->
        </form>
    </div>
    <!-- /.box -->
</div>
{% endif %}
<div class="col-md-6">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{{ LANG.t('menu_list',"Danh sách Menu") }}</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th>ID</th>
                    <th>{{ LANG.t('menu_title',"Tiêu đề") }}</th>
                    {% if ADMIN.hasPermission('menu/edit') %}
                    <th style="width: 80px">{{ LANG.t('menu_status',"Trạng thái") }}</th>
                    <th style="width: 40px">{{ LANG.t('menu_edit',"Sửa") }}</th>
                    {% endif %}
                    {% if ADMIN.hasPermission('menu/delete') %}
                    <th style="width: 40px">{{ LANG.t('menu_delete',"Xoá") }}</th>
                    {% endif %}
                </tr>
                {% for key, row in list %}
                    {% if not row.isRoot %}
                    <tr>
                        <td>{{ row.getId }}</td>
                        <td><a href="#" id="menus_title" class="editableText" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getMenuTitle }}" data-url="{{ MODULE_URL }}updateField" href="javascript:;">{{ row.getMenuTitle(levels[key]-1) }}</a></td>
                        {% if ADMIN.hasPermission('menu/edit') %}
                        <td id="td-{{ row.getId }}">{% if row.getStatus %}<a href="javascript:setStatus({{ row.getId }},'disable')" title="{{ LANG.t('menu_btn_active',"Menu này đang được bật, bấm vào đây để TẮT") }}"><i class="fa fa-2x fa-toggle-on">
                        {% else %}<a href="javascript:setStatus({{ row.getId }},'enable')" title="{{ LANG.t('menu_btn_disable',"Menu này đang tắt, bấm vào đây để BẬT") }}"><i class="fa fa-2x fa-toggle-off">{% endif %}</i></a></td>
                        <td><a href="{{ MODULE_URL }}edit/{{ row.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                        {% endif %}
                        {% if ADMIN.hasPermission('menu/delete') %}
                        <td><a href="javascript:confirmDelete('{{ LANG.t('menu_confirm_delete',"Bạn có thật sự muốn xóa?") }}', '{{ MODULE_URL }}delete/{{ row.getId }}')"><i class="text-red fa fa-2x fa-close">&nbsp;</i></a></td>
                        {% endif %}
                    </tr>
                    {% endif %}
                {% endfor %}
            </table>
        </div>
        <!-- /.box-body -->
    </div>
    <!-- /.box -->
    </div>
{% endblock %}
{% block custom_js %}
{% include 'partials/setStatus.tpl' %}
{% include 'partials/editable.tpl' %}
<script type="text/javascript">
jQuery(function ($) {
    $(document).ready(function() {
        $("#frm").validate({
            rules: {
                menus_title: {
                    required: true
                },
                menus_parent_id: {
                    required: true
                }
            }
        });
    });
});
</script>
{% endblock custom_js %}
