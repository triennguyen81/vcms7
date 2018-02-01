{% extends 'layout.tpl' %}
{% block header %}{% lang crontask_index_header = "Quản lý tác vụ định kỳ" %} {% endblock %}
{% block body %}
<div class="col-md-4">
    {% include 'Crontask/form.tpl' %}
</div>
<div class="col-md-8">
    <form action="{{ MODULE_URL }}MultiUpdate" method="post">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang crontask_list = "Danh sách tác vụ" %}</h3>
            <div id="sticker" class="btn-group">
                <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_btn_delete_title = "Xóa hết các mục đã chọn" %}"><i class="fa fa-remove"></i> {% lang global_btn_delete = "Xóa" %}</button>
            </div>
        </div>
        <div class="box-body table-responsive no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th style="width: 20px"><input name="chkAll" class="minimal" type="checkbox"></th>
                    <th>{% lang crontask_title = "Tên tác vụ" %}</th>
                    <th>{% lang crontask_path = "Đường dẫn" %}</th>
                    <th>{% lang crontask_key = "Mã xác thực" %}</th>
                    <th style="width: 80px">{% lang adminmenu_status = "Trạng thái" %}</th>
                    <th style="width: 40px">{% lang adminmenu_edit_action = "Sửa" %}</th>
                    <th style="width: 40px">{% lang adminmenu_delete_action = "Xoá" %}</th>
                </tr>
                {% for item in crontasks %}
                <tr>
                    <td>
                        <input name="chkId[]" class="minimal chk_file_types_item" type="checkbox" value="{{ item.getId }}">
                    </td>
                    <td>{{ item.getName }}</td>
                    <td>{{ item.getPath }}</td>
                    <td>{{ item.getKeyEncoded }}</td>
                    <td id="td-{{ item.getId }}">{% if item.getStatus %}<a href="javascript:setStatus({{ item.getId }},'disable')" title="{% lang noedit adminmenu_btn_active = "Menu này đang được bật, bấm vào đây để TẮT" %}"><i class="fa fa-2x fa-toggle-on">
                        {% else %}<a href="javascript:setStatus({{ item.getId }},'enable')" title="{% lang noedit adminmenu_btn_disable = "Menu này đang tắt, bấm vào đây để BẬT" %}"><i class="fa fa-2x fa-toggle-off">{% endif %}</i></a></td>
                    <td><a href="{{ MODULE_URL }}edit/{{ item.getId() }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                    <td><a data-objact="delete" data-objname="{{ item.getTitle }}" data-objid="{{ item.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                </tr>
                    {% if item.hasChild() %}
                        {% for childmenu in item.getChildren() %}
                        <tr>
                            <td>
                                <input name="chkId[]" class="minimal chk_file_types_item" type="checkbox" value="{{ childitem.getId }}">
                            </td>
                            <td><i class="fa fa-angle-double-right">&nbsp;</i> {{ childitem.getTitle() }}</td>
                            <td>
                                <input name="chkOrder[]" type="text" class="form-control" value="{{ childitem.getOrder }}" />
                                <input name="hdId[]" type="hidden" class="form-control" value="{{ childitem.getId }}" />
                            </td>
                            <td id="td-{{ childitem.getId }}">{% if childitem.getStatus %}<a href="javascript:setStatus({{ childitem.getId }},'disable')" title="{% lang noedit adminmenu_btn_enable = "Đang ở trạng thái kích hoạt, bấm vào đây để vô hiệu hóa" %}"><i class="fa fa-2x fa-toggle-on">
                                {% else %}<a href="javascript:setStatus({{ childitem.getId }},'enable')" title="{% lang noedit adminmenu_btn_disable = "Đang ở trạng thái vô hiệu hóa, bấm vào đây để kích hoạt" %}"><i class="fa fa-2x fa-toggle-off">{% endif %}</i></a></td>
                            <td><a href="{{ MODULE_URL }}edit/{{ childitem.getId() }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                            <td><a data-objact="delete" data-objname="{{ childitem.getTitle }}" data-objid="{{ childitem.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa fa-2x fa-close">&nbsp;</i></a></td>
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
$('#icon').iconpicker('setIcon', '{{ adminitem.getIcon }}');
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
