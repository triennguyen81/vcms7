<div class="col-md-8">
    <form action="{{ MODULE_URL }}MultiUpdate" method="post">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang rest_list = 'Danh sách REST' %}</h3>
        </div>
        <div class="box-body table-responsive no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th style="width: 20px"><input name="chkAll" class="minimal" type="checkbox"></th>
                    <th>{% lang rest_name = 'Tên' %}</th>
                    <th>{% lang rest_description = 'Mô tả' %}</th>
                    <th style="width: 80px">{% lang rest_status = 'Trạng thái' %}</th>
                    <th style="width: 40px">{% lang rest_edit_action = 'Sửa' %}</th>
                    <th style="width: 40px">{% lang rest_delete_action = 'Xoá' %}</th>
                </tr>
                {% for item in items %}
                <tr>
                    <td>
                        <input name="chkId[]" class="minimal chk_file_types_item" type="checkbox" value="{{ menu.getId }}">
                    </td>
                    <td>{{ item.getName }}</td>
                    <td>
                        {{ item.getDescription }}
                    </td>
                    <td id="td-{{ item.getId }}">{% if item.getStatus %}<a href="javascript:setStatus({{ item.getId }},'disable')" title="{% lang noedit rest_btn_active = 'REST này đang được bật, bấm vào đây để TẮT' %}"><i class="fa fa-2x fa-toggle-on">
                        {% else %}<a href="javascript:setStatus({{ item.getId }},'enable')" title="{% lang noedit rest_btn_disable = 'REST này đang tắt, bấm vào đây để BẬT' %}"><i class="fa fa-2x fa-toggle-off">{% endif %}</i></a></td>
                    <td><a title="{% lang noedit rest_edit_title = 'Chỉnh sửa thông tin' %}" href="{{ MODULE_URL }}edit/{{ item.getId() }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                    <td><a title="{% lang noedit rest_delete_title = 'Xoá REST này' %}" data-objact="delete" data-objname="{{ item.getName }}" data-objid="{{ item.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                </tr>
                {% endfor %}
            </table>
        </div><!-- .box-body -->
        <div class="box-footer">
            <div class="btn-group">
                <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_button_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i> {% lang global_button_delete = 'Xóa' %}</button>
            </div>
        </div>
    </div><!-- .box-info -->
    </form>
</div>
