<table class="table dataTable table-responsive table-hover table-striped">
    <thead>
        <tr>
            <th style="width: 50px">
                <a title="{% lang noedit global_sort_by_this_column = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}all&sort=id{{ REQUEST.get('order') == '' ? '&order=desc' }}">ID</a>
            </th>
            <th>
                <a title="{% lang noedit global_sort_by_this_column = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}all&sort=title{{ REQUEST.get('order') == '' ? '&order=desc' }}">{% lang pos_name = 'Tên cửa hàng' %}</a>
            </th>
            <th style="min-width: 135px">{% lang pos_action = "Tác vụ" %}</th>
            <th class="hidden-xs" style="width: 120px">{% lang pos_phone = 'Điện thoại' %}</th>
            <th class="hidden-xs" style="width: 200px">{% lang pos_address = 'Địa chỉ' %}</th>
            <th class="hidden-xs">
                <a title="{% lang noedit global_sort_by_this_column = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}all&sort=id{{ REQUEST.get('order') == '' ? '&order=desc' }}">{% lang pos_created_at = "Ngày tạo" %}</a>
            </th>
            {% hasperm 'pos/edit' %}<th style="width: 80px"><hasperm>{% lang global_status = 'Trạng thái' %}</hasperm></th>{% endperm %}
            {% hasperm 'pos/edit' %}<th style="width: 50px"><hasperm>{% lang pos_edit = 'Sửa' %}</hasperm></th>{% endperm %}
            {% hasperm 'pos/trash' %}<th style="width: 50px"><hasperm>{% lang pos_delete = 'Xoá' %}</hasperm></th>{% endperm %}
        </tr>
    </thead>
    <tbody>
    {% for key, row in poss %}
        <tr>
            <td>{{ row.getId }}</td>
            <td>{{ row.getTitle }}
                <p class="help-block">{{ row.getDescription }}</p>
            </td>
            <td class="btn-group">
                <a href="{{ MODULE_URL }}sale/add/{{ row.getId }}" class="btn btn-info" title="{% lang noedit pos_input_sale = 'Ghi nhận bán hàng' %}"><i class="fa fa-usd"></i></a>
                <a href="{{ MODULE_URL }}sale/view/{{ row.getId }}" class="btn btn-info" title="{% lang noedit pos_view_sale = 'Xem hoạt động bán hàng' %}"><i class="fa fa-list"></i></a>
                {% hasperm 'pos/target/edit' %}
                <a href="{{ MODULE_URL }}target/{{ row.getId }}" class="btn btn-info" title="{% lang noedit pos_sale_target_day_title = 'Thiết lập chỉ tiêu theo ngày' %}"><i class="fa fa-calendar"></i></a>
                {% endperm %}
            </td>
            <td class="hidden-xs">{{ row.getPhone }}</td>
            <td class="hidden-xs">{{ row.getAddress }}</td>
            <td class="hidden-xs">{{ row.getCreatedAt|date('d/m/Y') }}</td>

            {% hasperm 'pos/edit' %}<td><hasperm><a class="vs-status" data-id="{{ row.getId }}" data-status={{ row.getStatus?'true':'false' }} href="#" title="{% if row.getStatus %}{% lang noedit global_btn_status_enable = "Trạng thái đang được bật, bấm vào đây để TẮT" %}{% else %}{% lang noedit global_btn_status_disable = "Trạng thái đang được tắt, bấm vào đây để BẬT" %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ row.getStatus?'on':'off' }}"></i></a></hasperm></td>{% endperm %}
            {% hasperm 'pos/edit' %}<td><hasperm><a href="{{ MODULE_URL }}edit/{{ row.getId }}" class="btn btn-info"><i class="fa fa-edit"></i></a></hasperm></td>{% endperm %}
            {% hasperm 'pos/trash' %}<td class="btn-group">
                <hasperm><a data-title="{{ row.getTitle }}" data-url="{{ MODULE_URL }}trash/{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"  data-confirm-title="{% lang pos_trash_confirm_title = 'Bạn có chắc muốn xoá cửa hàng này' %}" data-message="{% lang pos_trash_message = 'Toàn bộ thông tin liên quan đến cửa hàng sẽ không hiển thị ở các thống kê sau khi xoá. Đồng thời, cửa hàng cũng sẽ được chuyển sang <a href=\'%s\'><b>thùng rác</b></a> và bạn phục hồi bất cứ khi nào.' MODULE_URL~'all/trash' %}" class="btn btn-default">
                    <i class="fa fa-trash"></i></a></hasperm>
            </td>{% endperm %}
        </tr>
    {% endfor %}
    </tbody>
</table>
