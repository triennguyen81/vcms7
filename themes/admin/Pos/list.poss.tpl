{% set pagingURL = MODULE_URL~'all/'~REQUEST.vs(2) %}
<div class="table-responsive">
    {% include 'partials/paging.tpl' %}
    <table id="pos-list" class="table dataTable table-hover table-striped">
        <thead>
            <tr>
                <th style="width: 30px">
                    <a title="{% lang noedit global_sort_by_this_column = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}all&sort=id{{ REQUEST.get('order') == '' ? '&order=desc' }}">ID</a>
                </th>
                <th class="pos-title">
                    <a title="{% lang noedit global_sort_by_this_column = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}all&sort=title{{ REQUEST.get('order') == '' ? '&order=desc' }}">{% lang pos_name = 'Tên cửa hàng' %}</a>
                </th>
                <th class="pos-list-action" style="min-width: 135px">{% lang pos_action = "Tác vụ" %}</th>
                <th class="hidden-xs hidden-sm" style="width: 120px">{% lang pos_phone = 'Điện thoại' %}</th>
                <th class="hidden-xs hidden-sm hidden-md" style="width: 200px">{% lang pos_address = 'Địa chỉ' %}</th>
                <th class="hidden-xs hidden-sm"><a title="{% lang noedit global_sort_by_this_column = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}all&sort=id{{ REQUEST.get('order') == '' ? '&order=desc' }}">{% lang pos_created_at = "Ngày tạo" %}</a></th>
                {% hasperm 'pos/edit' %}<th class="pos-list-action" style="width: 80px"><hasperm>{% lang global_status = 'Trạng thái' %}</hasperm></th>{% endperm %}
                {% if ADMIN.hasPermission('pos/edit') or ADMIN.hasPermission('pos/recover') or ADMIN.hasPermission('pos/trash') or ADMIN.hasPermission('pos/delete') %}<th class="pos-list-action" style="min-width: 95px">{% lang pos_function = 'Điều chỉnh' %}</th>{% endif %}
            </tr>
        </thead>
        <tbody>
        {% for key, row in poss %}
            <tr>
                <td>{{ row.getId }}</td>
                <td class="pos-title">{{ row.getTitle }}
                    <p class="help-block">{{ row.getDescription }}</p>
                    <div class="btn-group pos-list-action-mobile">
                        <a href="{{ MODULE_URL }}sale/add/{{ row.getId }}" class="btn btn-info" title="{% lang noedit pos_input_sale = 'Ghi nhận bán hàng' %}"><i class="fa fa-usd"></i></a>
                        <a href="{{ MODULE_URL }}sale/view/{{ row.getId }}" class="btn btn-info" title="{% lang noedit pos_view_sale = 'Xem hoạt động bán hàng' %}"><i class="fa fa-list"></i></a>
                        {% hasperm 'pos/target/edit' %}
                        <a href="{{ MODULE_URL }}target/{{ row.getId }}" class="btn btn-info" title="{% lang noedit pos_sale_target_day_title = 'Thiết lập chỉ tiêu theo ngày' %}"><i class="fa fa-calendar"></i></a>
                        {% endperm %}
                        {% if REQUEST.vs(2) != 'trash' %}{% hasperm 'pos/edit' %}<a href="{{ MODULE_URL }}edit/{{ row.getId }}" class="btn btn-info"><i class="fa fa-edit"></i></a>{% endperm %}{% endif %}
                        {% if (REQUEST.vs(2) == 'trash' or REQUEST.vs(2) == 'all') and row.isDeleted %}
                            {% hasperm 'pos/recover' %}<a title="{% lang noedit pos_recover_this_pos = 'Phục hồi cửa hàng này' %}" data-title="{{ row.getTitle }}" data-url="{{ MODULE_URL }}recover/{{ row.getId }}/{{ REQUEST.vs(2) }}" data-toggle="modal" data-target="#modal-confirm" href="#"  data-confirm-title="{% lang noedit pos_recover_confirm_title = 'Bạn có chắc muốn phục hồi cửa hàng này' %}" data-message="{% lang noedit pos_recover_message = 'Toàn bộ thông tin liên quan đến cửa hàng sẽ hiển thị trở lại sau khi phục hồi.' %}" class="btn btn-success"><i class="fa fa-reply"></i></a>{% endperm %}
                        {% endif %}
                        {% if REQUEST.vs(2) != 'trash' and not row.isDeleted %}
                            {% hasperm 'pos/trash' %}<a title="{% lang noedit pos_trash_this_pos = 'Xoá cửa hàng này' %}" data-title="{{ row.getTitle }}" data-url="{{ MODULE_URL }}trash/{{ row.getId }}/{{ REQUEST.vs(2) }}" data-toggle="modal" data-target="#modal-confirm" href="#"  data-confirm-title="{% lang noedit pos_trash_confirm_title = 'Bạn có chắc muốn xoá cửa hàng này' %}" data-message="{% lang noedit pos_trash_message = 'Toàn bộ thông tin liên quan đến cửa hàng sẽ không hiển thị ở các thống kê sau khi xoá. Đồng thời, cửa hàng cũng sẽ được chuyển sang <a href=\'%s\'><b>thùng rác</b></a> và bạn phục hồi bất cứ khi nào.' MODULE_URL~'all/trash' %}" class="btn btn-default"><i class="fa fa-trash"></i></a>{% endperm %}
                        {% endif %}
                        {% if REQUEST.vs(2) == 'trash' %}
                            {% hasperm 'pos/delete' %}<a title="{% lang noedit pos_delete_this_pos = 'Xoá vĩnh viễn cửa hàng này' %}" data-title="{{ row.getTitle }}" data-url="{{ MODULE_URL }}delete/{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#" data-confirm-title="{% lang noedit pos_delete_confirm_title = 'Bạn có chắc muốn <u>xoá vĩnh viễn</u> cửa hàng này' %}" data-message="{% lang noedit pos_delete_message = 'Toàn bộ thông tin liên quan đến cửa hàng sẽ không thể phục hồi sau khi bị xoá vĩnh viễn. Vui lòng cân nhắc kỹ lưỡng trước khi thực hiện tác vụ này.' %}" class="btn btn-danger"><i class="fa fa-close"></i></a>{% endperm %}
                        {% endif %}
                    </div>
                </td>
                <td class="pos-list-action" class="btn-group">
                    <a href="{{ MODULE_URL }}sale/add/{{ row.getId }}" class="btn btn-info" title="{% lang noedit pos_input_sale = 'Ghi nhận bán hàng' %}"><i class="fa fa-usd"></i></a>
                    <a href="{{ MODULE_URL }}sale/view/{{ row.getId }}" class="btn btn-info" title="{% lang noedit pos_view_sale = 'Xem hoạt động bán hàng' %}"><i class="fa fa-list"></i></a>
                    {% hasperm 'pos/target/edit' %}
                    <a href="{{ MODULE_URL }}target/{{ row.getId }}" class="btn btn-info" title="{% lang noedit pos_sale_target_day_title = 'Thiết lập chỉ tiêu theo ngày' %}"><i class="fa fa-calendar"></i></a>
                    {% endperm %}
                </td>
                <td class="hidden-xs hidden-sm">{{ row.getPhone }}</td>
                <td class="hidden-xs hidden-sm hidden-md">{{ row.getAddress }}</td>
                <td class="hidden-xs hidden-sm">{{ row.getCreatedAt|date('d/m/Y') }}</td>
                {% hasperm 'pos/edit' %}<td class="pos-list-action"><hasperm><a class="vs-status" data-id="{{ row.getId }}" data-status={{ row.getStatus?'true':'false' }} href="#" title="{% if row.getStatus %}{% lang noedit global_btn_status_enable = "Trạng thái đang được bật, bấm vào đây để TẮT" %}{% else %}{% lang noedit global_btn_status_disable = "Trạng thái đang được tắt, bấm vào đây để BẬT" %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ row.getStatus?'on':'off' }}"></i></a></hasperm></td>{% endperm %}
                <td class="btn-group pos-list-action">
                {% if REQUEST.vs(2) != 'trash' %}{% hasperm 'pos/edit' %}<a href="{{ MODULE_URL }}edit/{{ row.getId }}" class="btn btn-info"><i class="fa fa-edit"></i></a>{% endperm %}{% endif %}
                {% if (REQUEST.vs(2) == 'trash' or REQUEST.vs(2) == 'all') and row.isDeleted %}
                    {% hasperm 'pos/recover' %}<a title="{% lang noedit pos_recover_this_pos = 'Phục hồi cửa hàng này' %}" data-title="{{ row.getTitle }}" data-url="{{ MODULE_URL }}recover/{{ row.getId }}/{{ REQUEST.vs(2) }}" data-toggle="modal" data-target="#modal-confirm" href="#"  data-confirm-title="{% lang noedit pos_recover_confirm_title = 'Bạn có chắc muốn phục hồi cửa hàng này' %}" data-message="{% lang noedit pos_recover_message = 'Toàn bộ thông tin liên quan đến cửa hàng sẽ hiển thị trở lại sau khi phục hồi.' %}" class="btn btn-success"><i class="fa fa-reply"></i></a>{% endperm %}
                {% endif %}
                {% if REQUEST.vs(2) != 'trash' and not row.isDeleted %}
                    {% hasperm 'pos/trash' %}<a title="{% lang noedit pos_trash_this_pos = 'Xoá cửa hàng này' %}" data-title="{{ row.getTitle }}" data-url="{{ MODULE_URL }}trash/{{ row.getId }}/{{ REQUEST.vs(2) }}" data-toggle="modal" data-target="#modal-confirm" href="#"  data-confirm-title="{% lang noedit pos_trash_confirm_title = 'Bạn có chắc muốn xoá cửa hàng này' %}" data-message="{% lang noedit pos_trash_message = 'Toàn bộ thông tin liên quan đến cửa hàng sẽ không hiển thị ở các thống kê sau khi xoá. Đồng thời, cửa hàng cũng sẽ được chuyển sang <a href=\'%s\'><b>thùng rác</b></a> và bạn phục hồi bất cứ khi nào.' MODULE_URL~'all/trash' %}" class="btn btn-default"><i class="fa fa-trash"></i></a>{% endperm %}
                {% endif %}
                {% if REQUEST.vs(2) == 'trash' %}
                    {% hasperm 'pos/delete' %}<a title="{% lang noedit pos_delete_this_pos = 'Xoá vĩnh viễn cửa hàng này' %}" data-title="{{ row.getTitle }}" data-url="{{ MODULE_URL }}delete/{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#" data-confirm-title="{% lang noedit pos_delete_confirm_title = 'Bạn có chắc muốn <u>xoá vĩnh viễn</u> cửa hàng này' %}" data-message="{% lang noedit pos_delete_message = 'Toàn bộ thông tin liên quan đến cửa hàng sẽ không thể phục hồi sau khi bị xoá vĩnh viễn. Vui lòng cân nhắc kỹ lưỡng trước khi thực hiện tác vụ này.' %}" class="btn btn-danger"><i class="fa fa-close"></i></a>{% endperm %}
                {% endif %}
                </td>
            </tr>
        {% endfor %}
        </tbody>
    </table>
    {% include 'partials/paging.tpl' %}
</div>
