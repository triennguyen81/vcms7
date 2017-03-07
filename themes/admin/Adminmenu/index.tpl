{% extends 'layout.tpl' %}
{% block custom_css %}
<!-- Bootstrap-Iconpicker -->
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap-iconpicker/css/bootstrap-iconpicker.min.css"/>
{% endblock %}
{% block header %}{% lang adminmenu_index_header = "Quản lý menu admin" %} {% endblock %}
{% block body %}
<<<<<<< HEAD
    {% include 'Adminmenu/form.tpl' %}
    {% include 'Adminmenu/list.tpl' %}
=======
{% if ADMIN.hasPermission('adminmenu/index') %}
<div class="col-md-4">
    {% include 'Adminmenu/form.tpl' %}
</div>
{% endif %}
<div class="col-md-8">
    <form action="{{ MODULE_URL }}MultiUpdate" method="post">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang adminmenu_current_list = "Danh sách Menu" %}</h3>
            <div id="sticker" class="btn-group">
                <button name="action_multi_change_order" class="btn btn-info" type="submit" value="1" title="{% lang noedit global_btn_order_title = "Cập nhật thứ tự" %}"><i class="fa fa-sort-numeric-asc"></i> {% lang global_btn_order = "Sắp xếp" %}</button>
                <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_btn_delete_title = "Xóa hết các mục đã chọn" %}"><i class="fa fa-remove"></i> {% lang global_btn_delete = "Xóa" %}</button>
            </div>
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

        </div>
    </div><!-- .box-info -->
    </form>
</div>
>>>>>>> c60b5721b131a885fd3d1f54591d74381fd81666
{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
<!-- Bootstrap-Iconpicker Iconset for Font Awesome -->
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}bootstrap-iconpicker/js/iconset/iconset-fontawesome-4.2.0.min.js"></script>
<!-- Bootstrap-Iconpicker -->
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}bootstrap-iconpicker/js/bootstrap-iconpicker.min.js"></script>
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript">
initCheckAll();
$(document).ready(function(){
$("#sticker").sticky({ topSpacing: 60, zIndex: 999});
});
$('#icon').iconpicker('setIcon', '{{ adminmenu.getIcon }}');
$("#frm").validate({
    rules: {
        title: {
            required: true
        },
    },
    messages: {
        title: {
            required: "{% lang noedit adminmenu_required_title = "Bạn chưa nhập vào tiêu đề "%}",
        },
    }
});
</script>
{% include 'partials/setStatus.tpl' %}
{% endblock %}
