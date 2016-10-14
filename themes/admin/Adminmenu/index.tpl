{% extends 'layout.tpl' %}
{% block custom_css %}
<!-- Bootstrap-Iconpicker -->
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap-iconpicker/css/bootstrap-iconpicker.min.css"/>
{% endblock %}
{% block header %}{% lang adminmenu_index_header = "Quản lý menu admin" %} {% endblock %}
{% block body %}
{% if ADMIN.hasPermission('adminmenu/index') %}
<div class="col-md-4">
    <form action="{{ MODULE_URL }}{% if not edit %}index{% else %}edit{% endif %}" method="post">
    <div class="box box-info">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">{% if not edit %}{% lang adminmenu_create = "Tạo Menu mới" %}
                {% else %}{% lang adminmenu_edit = "Chỉnh Sửa Menu: " %}<b>{{ menudata.admin_menus_title }}</b>{% endif %}
            </h3>
        </div>
        <div class="box-body">
            {% if menudata.admin_menus_id %}<input type="hidden" name="admin_menus_id" value="{{ menudata.admin_menus_id }}" />{% endif %}
            <div class="form-group">
                <label>{% lang adminmenu_title = "Tiêu đề" %}</label>
                <input type="text" class="form-control" name="admin_menus_title" value="{{ menudata.admin_menus_title }}" />
            </div>
            <div class="form-group">
                <label>{% lang adminmenu_parent = "Menu cha" %}</label>
                <select class="form-control" name="admin_menus_parent_id">
                    <option value="0">{% lang adminmenu_root = "Root" %}</option>
                    {% for key, menu in items %}
                    <option value="{{ menu.getId }}"{% if menu.getId == menudata.admin_menus_parent_id %} selected{% endif %}>{{ menu.getTitle('- ') }}</option>
                    {% endfor %}
                </select>
                <p class="help-block">{% lang adminmenu_parent_help = "Chọn menu cha" %}</p>
            </div>
            <div class="form-group">
                <label>{% lang adminmenu_path = "Đường dẫn" %}</label>
                <input type="text" class="form-control" name="admin_menus_path" value="{{ menudata.admin_menus_path }}" />
                <p class="help-block">{% lang adminmenu_path_help = "Nhập vào đường dẫn bắt đầu bằng tên Controller. Ví dụ: Adminmenu/index" %}</p>
            </div>
            <div class="form-group">
                <label>{% lang adminmenu_icon = "Biểu tượng" %}</label>
                <!-- Button tag -->
                <!--<div id="admin_menus_icon" data-icon="{{ menudata.admin_menus_icon }}" role="iconpicker" data-footer="false" name="admin_menus_icon" data-iconset="fontawesome" data-rows="2" data-cols="12" data-unselected-class="btn-info">
                </div>-->
                <div class="button"><button id="admin_menus_icon" class="btn btn-info" role="iconpicker" data-icon="" name="admin_menus_icon" data-iconset="fontawesome" data-unselected-class="btn-info" data-cols="10"></button>
                </div>
            </div>
            <div class="form-group">
                <label>{% lang adminmenu_order = "Thứ tự" %}</label>
                <input type="text" class="form-control" name="admin_menus_order" value="{{ menudata.admin_menus_order }}" />
            </div>
            <div class="form-group">
                <label>{% lang adminmenu_status = "Trạng thái" %}</label>
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="admin_menus_status" value="1"{{ menudata.admin_menus_status or menudata.admin_menus_status is not defined ? 'checked="checked"' }} class="minimal" /> {% lang global_enable = "Kích hoạt" %}
                    </label>
                </div>
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="admin_menus_status" value="0"{{ menudata.admin_menus_status is defined and menudata.admin_menus_status == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_disable = "Vô hiệu hóa" %}
                    </label>
                </div>
            </div>
        </div><!-- .box-body -->
        <div class="box-footer">
            <button type="submit" name="submit" class="btn btn-primary">
                {% if not edit %}{% lang adminmenu_add_btn = "Thêm mới" %}
                {% else %}{% lang adminmenu_edit_btn = "Sửa" %}{% endif %}
            </button>
            {% if not edit %}<button type="reset" class="btn btn-default pull-right">{% lang adminmenu_cancel_btn = "Bỏ qua" %}</button>
            {% else %}<a href="{{ MODULE_URL }}" class="btn btn-default pull-right" title="{% lang noedit global_cancel_button = "Bỏ qua" %}">{% lang global_cancel_button = "Bỏ qua" %}</a>{% endif %}
        </div><!-- .box-footer -->
    </div>
    </form>
</div>
{% endif %}
<div class="col-md-8">
    <form action="{{ MODULE_URL }}MultiUpdate" method="post">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang adminmenu_current_list = "Danh sách Menu" %}</h3>
        </div>
        <div class="box-body table-responsive no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th style="width: 20px"><input name="chkAll" class="minimal" type="checkbox"></th>
                    <th>{% lang adminmenu_title = "Tiêu đề" %}</th>
                    <th style="width: 100px">{% lang global_order = "Thứ tự" %}</th>
                    <th style="width: 80px">{% lang adminmenu_status = "Trạng thái" %}</th>
                    <th style="width: 40px">{% lang adminmenu_edit_action = "Sửa" %}</th>
                    <th style="width: 40px">{% lang adminmenu_delete_action = "Xoá" %}</th>
                </tr>
                {% for menu in items %}
                <tr>
                    <td>
                        <input name="chkId[]" class="minimal chk_file_types_item" type="checkbox" value="{{ menu.getId }}">
                    </td>
                    <td><b>{{ menu.getTitle }}</b></td>
                    <td>
                        <input name="chkOrder[]" type="text" class="form-control" value="{{ menu.getOrder }}" />
                        <input name="hdId[]" type="hidden" class="form-control" value="{{ menu.getId }}" />
                    </td>
                    <td id="td-{{ menu.getId }}">{% if menu.getStatus %}<a href="javascript:setStatus({{ menu.getId }},'disable')" title="{% lang noedit adminmenu_btn_active = "Menu này đang được bật, bấm vào đây để TẮT" %}"><i class="fa fa-2x fa-toggle-on">
                        {% else %}<a href="javascript:setStatus({{ menu.getId }},'enable')" title="{% lang noedit adminmenu_btn_disable = "Menu này đang tắt, bấm vào đây để BẬT" %}"><i class="fa fa-2x fa-toggle-off">{% endif %}</i></a></td>
                    <td><a href="{{ MODULE_URL }}edit/{{ menu.getId() }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                    <td><a data-objact="delete" data-objname="{{ menu.getTitle }}" data-objid="{{ menu.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                </tr>
                    {% if menu.hasChild() %}
                        {% for childmenu in menu.getChildren() %}
                        <tr>
                            <td>
                                <input name="chkId[]" class="minimal chk_file_types_item" type="checkbox" value="{{ childmenu.getId }}">
                            </td>
                            <td><i class="fa fa-angle-double-right">&nbsp;</i> {{ childmenu.getTitle() }}</td>
                            <td>
                                <input name="chkOrder[]" type="text" class="form-control" value="{{ childmenu.getOrder }}" />
                                <input name="hdId[]" type="hidden" class="form-control" value="{{ childmenu.getId }}" />
                            </td>
                            <td id="td-{{ childmenu.getId }}">{% if childmenu.getStatus %}<a href="javascript:setStatus({{ childmenu.getId }},'disable')" title="{% lang noedit adminmenu_btn_enable = "Đang ở trạng thái kích hoạt, bấm vào đây để vô hiệu hóa" %}"><i class="fa fa-2x fa-toggle-on">
                                {% else %}<a href="javascript:setStatus({{ childmenu.getId }},'enable')" title="{% lang noedit adminmenu_btn_disable = "Đang ở trạng thái vô hiệu hóa, bấm vào đây để kích hoạt" %}"><i class="fa fa-2x fa-toggle-off">{% endif %}</i></a></td>
                            <td><a href="{{ MODULE_URL }}edit/{{ childmenu.getId() }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                            <td><a data-objact="delete" data-objname="{{ childmenu.getTitle }}" data-objid="{{ childmenu.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa fa-2x fa-close">&nbsp;</i></a></td>
                        </tr>{% endfor %}
                    {% endif %}
                {% endfor %}
            </table>
        </div><!-- .box-body -->
        <div class="box-footer">
            <div class="btn-group">
                <button name="action_multi_change_order" class="btn btn-info" type="submit" value="1" title="{% lang noedit global_button_order_title = "Cập nhật thứ tự" %}"><i class="fa fa-sort-numeric-asc"></i> {% lang global_button_order = "Sắp xếp" %}</button>
                <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_button_delete_title = "Xóa hết các mục đã chọn" %}"><i class="fa fa-remove"></i> {% lang global_button_delete = "Xóa" %}</button>
            </div>
        </div>
    </div><!-- .box-info -->
    </form>
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
<!-- Bootstrap-Iconpicker Iconset for Font Awesome -->
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}bootstrap-iconpicker/js/iconset/iconset-fontawesome-4.2.0.min.js"></script>
<!-- Bootstrap-Iconpicker -->
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}bootstrap-iconpicker/js/bootstrap-iconpicker.min.js"></script>
<script type="text/javascript">
initCheckAll();

$('#admin_menus_icon').iconpicker('setIcon', '{{ menudata.admin_menus_icon }}');
</script>
{% include 'partials/setStatus.tpl' %}
{% endblock %}
