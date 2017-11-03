{% extends 'layout.tpl' %}
{% block custom_css %}
<!-- Bootstrap-Iconpicker -->
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap-iconpicker/css/bootstrap-iconpicker.min.css"/>
{% endblock %}
{% block header %}{% lang adminmenu_index_header = "Quản lý menu admin" %} {% endblock %}
{% block body %}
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
                    <td>
                        <b>
                            <a title="{% lang noedit article_edit_hint = "Bấm vào đây để chỉnh sửa tiêu đề" %}" data-name="title" class="editable-text" data-type="text" data-pk="{{ menu.getId }}" data-value="{{ menu.getTitle }}" data-url="{{ MODULE_URL }}editTitle" href="javascript:void(0);">{{ menu.getTitle }}</a>
                        </b>
                    </td>
                    <td>
                        <input name="chkOrder[]" type="text" class="form-control" value="{{ menu.getOrder }}" />
                        <input name="hdId[]" type="hidden" class="form-control" value="{{ menu.getId }}" />
                    </td>
                    <td><a class="vs-status" data-id="{{ menu.getId }}" data-status={{ menu.getStatus?'true':'false' }} href="#" title="{% if menu.getStatus %}{% lang global_btn_status_enable = "Trạng thái đang được bật, bấm vào đây để TẮT" %}{% else %}{% lang global_btn_status_disable = "Trạng thái đang được tắt, bấm vào đây để BẬT" %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ menu.getStatus?'on':'off' }}"></i></a></td>
                    <td><a href="{{ MODULE_URL }}edit/{{ menu.getId() }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                    <td><a data-url="{{ MODULE_URL }}delete/{{ menu.getId() }}" data-title="{{ menu.getTitle }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                </tr>
                    {% if menu.hasChild() %}
                        {% for childMenu in menu.getChildren %}
                        <tr>
                            <td>
                                <input name="chkId[]" class="minimal chk_file_types_item" type="checkbox" value="{{ childMenu.getId }}">
                            </td>
                            <td>
                                <i class="fa fa-angle-double-right">&nbsp;</i> <a title="{% lang noedit article_edit_hint = "Bấm vào đây để chỉnh sửa tiêu đề" %}" data-name="title" class="editable-text" data-type="text" data-pk="{{ childMenu.getId }}" data-value="{{ childMenu.getTitle }}" data-url="{{ MODULE_URL }}editTitle" href="javascript:void(0);">{{ childMenu.getTitle }}</a>
                            </td>
                            <td>
                                <input name="chkOrder[]" type="text" class="form-control" value="{{ childMenu.getOrder }}" />
                                <input name="hdId[]" type="hidden" class="form-control" value="{{ childMenu.getId }}" />
                            </td>
                            <td><a class="vs-status" data-id="{{ childMenu.getId }}" data-status={{ childMenu.getStatus?'true':'false' }} href="#" title="{% if childMenu.getStatus %}{% lang global_btn_status_enable = "Trạng thái đang được bật, bấm vào đây để TẮT" %}{% else %}{% lang global_btn_status_disable = "Trạng thái đang được tắt, bấm vào đây để BẬT" %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ childMenu.getStatus?'on':'off' }}"></i></a></td>
                            <td><a href="{{ MODULE_URL }}edit/{{ childMenu.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                            <td><a data-url="{{ MODULE_URL }}delete/{{ childMenu.getId }}" data-title="{{ childMenu.getTitle }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa fa-2x fa-close">&nbsp;</i></a></td>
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
{% endblock %}
{% block custom_js %}
{% include 'partials/editable.tpl' %}
{% include 'partials/confirm.tpl' %}
<!-- Bootstrap-Iconpicker Iconset for Font Awesome -->
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}bootstrap-iconpicker/js/iconset/iconset-fontawesome-4.2.0.min.js"></script>
<!-- Bootstrap-Iconpicker -->
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}bootstrap-iconpicker/js/bootstrap-iconpicker.min.js"></script>
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript">
$vsAdmin.initCheckAll();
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
{% endblock %}
