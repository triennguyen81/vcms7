{% extends 'layout.tpl' %}
{% block header %}
    {% lang supportonline_index_header = "Hỗ Trợ Trực Tuyến" %}
{% endblock header %}
{% block body %}
<div class="col-md-12">
    <div class="box box-default">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang supportonline_list_title = "Danh sách tài khoản hỗ trợ trực tuyến" %}</h3>
            <div class="pull-right">
                <button data-toggle="modal" data-target="#frm-support" class="btn btn-info">
                    {% lang supportonline_btn_create = "Thêm mới" %}
                </button>
            </div>
        </div>
        <form action="{{ MODULE_URL }}MultiUpdate" method="post">
        <div class="box-body table-responsive no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th style="width: 20px"><input name="chkAll" class="minimal" type="checkbox"></th>
                    <th>{% lang supportonline_name = "Tên" %}</th>
                    <th>{% lang supportonline_email = "Email" %}</th>
                    <th>{% lang supportonline_phone = "Số điện thoại" %}</th>
                    <th>{% lang supportonline_mobile = "Số di động" %}</th>
                    <th>{% lang supportonline_skype = "Skype" %}</th>
                    <th>{% lang supportonline_yahoo = "Yahoo" %}</th>
                    <th>{% lang supportonline_zalo = "Zalo" %}</th>
                    <th>{% lang supportonline_viber = "Viber" %}</th>
                    <th style="width: 100px">{% lang global_order = "Thứ tự" %}</th>
                    <th style="width: 100px">{% lang global_status = "Trạng thái" %}</th>
                    <th style="width: 40px">{% lang global_edit = "Sửa" %}</th>
                    <th style="width: 40px">{% lang global_delete = "Xoá" %}</th>
                </tr>
                {% for so in items %}
                    <tr>
                        <td>
                            <input name="chkId[]" class="minimal chk_file_types_item" type="checkbox" value="{{ type.getId }}">
                        </td>
                        <td><a id="support_online_name" class="editableText" data-type="text" data-pk="{{ so.getId }}" data-value="{{ so.getName }}" data-url="{{ MODULE_URL }}updateField" href="javascript:void(0);">{{ so.getName }}</a></td>
                        <td><a id="support_online_email" class="editableText" data-type="text" data-pk="{{ so.getId }}" data-value="{{ so.getEmail }}" data-url="{{ MODULE_URL }}updateField" href="javascript:void(0);">{{ so.getEmail }}</a></td>
                        <td><a id="support_online_phone" class="editableText" data-type="text" data-pk="{{ so.getId }}" data-value="{{ so.getPhone }}" data-url="{{ MODULE_URL }}updateField" href="javascript:void(0);">{{ so.getPhone }}</a></td>
                        <td><a id="support_online_mobile" class="editableText" data-type="text" data-pk="{{ so.getId }}" data-value="{{ so.getMobile }}" data-url="{{ MODULE_URL }}updateField" href="javascript:void(0);">{{ so.getMobile }}</a></td>
                        <td><a id="support_online_skype" class="editableText" data-type="text" data-pk="{{ so.getId }}" data-value="{{ so.getSkype }}" data-url="{{ MODULE_URL }}updateField" href="javascript:void(0);">{{ so.getSkype }}</a></td>
                        <td><a id="support_online_yahoo" class="editableText" data-type="text" data-pk="{{ so.getId }}" data-value="{{ so.getYahoo }}" data-url="{{ MODULE_URL }}updateField" href="javascript:void(0);">{{ so.getYahoo }}</a></td>
                        <td><a id="support_online_zalo" class="editableText" data-type="text" data-pk="{{ so.getId }}" data-value="{{ so.getZalo }}" data-url="{{ MODULE_URL }}updateField" href="javascript:void(0);">{{ so.getZalo }}</a></td>
                        <td><a id="support_online_viber" class="editableText" data-type="text" data-pk="{{ so.getId }}" data-value="{{ so.getViber }}" data-url="{{ MODULE_URL }}updateField" href="javascript:void(0);">{{ so.getViber }}</a></td>
                        <td>
                            <input name="chkOrder[]" type="text" class="form-control" value="{{ so.getOrder }}" />
                            <input name="hdId[]" type="hidden" class="form-control" value="{{ so.getId }}" />
                        </td>
                        <td id="td-{{ so.getId }}">{% if so.getStatus %}<a href="javascript:setStatus({{ so.getId }},'disable')" title="{% lang noedit supportonline_btn_active = "Trạng thái đang bật, bấm vào đây để TẮT" %}"><i class="fa fa-2x fa-toggle-on">
                            {% else %}<a href="javascript:setStatus({{ so.getId }},'enable')" title="{% lang noedit supportonline_btn_disable = "Trạng thái đang tắt, bấm vào đây để BẬT" %}"><i class="fa fa-2x fa-toggle-off">{% endif %}</i></a>
                        </td>
                        <td>
                            <a href="{{ MODULE_URL }}edit/{{ so.getId() }}">
                                <i class="fa fa-2x fa-edit">&nbsp;</i>
                            </a>
                        </td>
                        <td>
                            <a data-objact="delete" data-objname="{{ so.getName }}" data-objid="{{ so.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a>
                        </td>
                    </tr>
                {% endfor %}
            </table>
        </div>
        <div class="box-footer">
            <div class="btn-group">
            <button name="action_multi_change_order" class="btn btn-info" type="submit" value="1" title="{% lang noedit global_button_order_title = "Cập nhật thứ tự" %}"><i class="fa fa-sort-numeric-asc"></i> {% lang global_button_order = "Sắp xếp" %}</button>
            <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_button_delete_title = "Xóa hết các mục đã chọn" %}"><i class="fa fa-remove"></i> {% lang global_button_delete = "Xóa" %}</button>
        </div>
        </form>
        </div>
    </div>
</div><!-- .col-md-12 -->
{% include 'Supportonline/form.tpl' %}
{% endblock %}
{% block custom_js %}
{% include 'partials/setStatus.tpl' %}
{% include 'partials/confirm.tpl' %}
{% include 'partials/editable.tpl' %}
{% if edit or error %}
<script type="text/javascript">
$('#frm-support').modal('show');
</script>
{% endif %}
<script type="text/javascript">
checkAll();
</script>
{% endblock %}
