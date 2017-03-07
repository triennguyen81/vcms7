<div class="col-md-8">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang virtual_current_list = "Danh sách module" %}</h3>
            <div class="btn-group pull-right">
                <a href="{{ MODULE_URL }}export" title="{% lang noedit virtual_export = "Xuất dữ liệu toàn bộ module" %}" class="btn btn-info"><i class="fa fa-upload"></i></a>
                <a class="btn btn-info" data-toggle="modal" data-target="#modal-import" href="#" title="{% lang noedit virtual_import = "Nạp dữ liệu module ảo" %}"><i class="fa fa-download"></i></a>
            </div>
        </div>
        <div class="box-body no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                <th style="width: 40px;">{% lang virtual_id = "ID" %}</th>
                <th>{% lang virtual_name %}</th>
                <th>{% lang virtual_class %}</th>
                <th>{% lang virtual_parent_class %}</th>
                <th>{% lang virtual_status %}</th>
                <th style="width: 40px">{% lang virtual_edit_action = "Sửa" %}</th>
                <th style="width: 40px">{% lang virtual_delete_action = "Xoá" %}</th>
            </tr>
            {% for item in list %}<tr>
                <td>{{ item.getId }}</td>
                <td>{{ item.getName }}</td>
                <td>{{ item.getClass }}</td>
                <td>{{ item.getParentClass }}</td>
                <td id="td-{{ item.getId }}">{% if item.getStatus %}<a href="javascript:setStatus({{ item.getId }},'disable')" title="{% lang noedit global_btn_active = "Trạng thái đang bật, bấm vào đây để TẮT" %}"><i class="fa fa-2x fa-toggle-on">
                    {% else %}<a href="javascript:setStatus({{ item.getId }},'enable')" title="{% lang noedit global_btn_disable = "Trạng thái đang tắt, bấm vào đây để BẬT" %}"><i class="fa fa-2x fa-toggle-off">{% endif %}</i></a></td>
                <td><a title="{% lang noedit virtual_edit_item = "Chỉnh sửa module này" %}" href="{{ MODULE_URL }}edit/{{ item.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                <td><a title="{% lang noedit virtual_delete_item = "Xoá module này" %}" href="{{ MODULE_URL }}delete/{{ item.getId }}"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                </tr>
            {% endfor %}
            </table>
        </div>
        <div class="box-footer">{% include 'partials/paging.tpl' %}</div>
    </div>
</div>
{% include 'Language/form.import.tpl' %}
