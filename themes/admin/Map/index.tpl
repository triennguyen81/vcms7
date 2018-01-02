{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock %}
{% block header %}{% lang map_index_header = 'Bản đồ' %} {% endblock %}
{% block body %}
<div class="col-md-4">
    {% include 'Map/form.tpl' %}
</div>
<div class="col-md-8">
    <form action="{{ MODULE_URL }}MultiUpdate" method="post">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang map_list = 'Danh sách bản đồ' %}</h3>
            <div id="sticker" class="btn-group">
                <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i> {% lang global_btn_delete = 'Xóa' %}</button>
            </div>
        </div>
        <div class="box-body table-responsive no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th style="width: 20px"><input name="chkAll" class="minimal" type="checkbox"></th>
                    <th style="width: 100px">{% lang map_image = 'Hình' %}</th>
                    <th>{% lang map_title = 'Tiêu đề' %}</th>
                    <th style="width: 80px">{% lang global_status = 'Trạng thái' %}</th>
                    <th style="width: 160px">{% lang global_action = 'Tác vụ' %}</th>
                </tr>
                {% for map in maps %}
                <tr>
                    <td>
                        <input name="chkId[]" class="minimal chk_file_types_item" type="checkbox" value="{{ map.getId }}">
                    </td>
                    <td><img src="{{ FILE.getFeatured(map).getThumbURL(100, 90) }}" /></td>
                    <td>
                        <b><a title="{% lang noedit article_edit_hint = 'Bấm vào đây để chỉnh sửa tiêu đề' %}" data-name="title" class="editable-text" data-type="text" data-pk="{{ map.getId }}" data-value="{{ map.getTitle }}" data-url="{{ MODULE_URL }}editTitle" href="javascript:void(0);">{{ map.getTitle }}</a></b>
                        <p class="help-block">{{ map.getDescription }}</p>
                    </td>
                    <td><a class="vs-status" data-id="{{ map.getId }}" data-status={{ map.getStatus?'true':'false' }} href="#" title="{% if map.getStatus %}{% lang global_btn_status_enable = 'Trạng thái đang được bật, bấm vào đây để TẮT' %}{% else %}{% lang global_btn_status_disable = 'Trạng thái đang được tắt, bấm vào đây để BẬT' %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ map.getStatus?'on':'off' }}"></i></a></td>
                    <td class="btn-group">
                        <a title="{% lang map_btn_marker = 'Quản lý địa điểm cho bản đồ này' %}" class="btn btn-info" href="{{ MODULE_URL }}mark/{{ map.getId }}"><i class="fa fa-map-marker"></i></a>
                        <a class="btn btn-info" href="{{ MODULE_URL }}edit/{{ map.getId }}"><i class="fa fa-edit"></i></a>
                        <a class="btn btn-danger" data-url="{{ MODULE_URL }}delete/{{ map.getId }}" data-title="{{ map.getTitle }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="fa fa-close"></i></a>
                    </td>
                </tr>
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
{% include 'File/Input/container.js.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript">
$vsAdmin.initCheckAll();
$(document).ready(function(){
$("#sticker").sticky({ topSpacing: 60, zIndex: 999});
});
$("#frm").validate({
    rules: {
        title: {
            required: true
        },
    },
    messages: {
        title: {
            required: "{% lang noedit adminmenu_required_title = 'Bạn chưa nhập vào tiêu đề' %}",
        },
    }
});
</script>
{% endblock %}
