<table class="vs-table vs-table-bordered table table-bordered table-hover table-striped">
    <thead>
        <tr>
            <th style="width: 50px">ID</th>
            <th style="width: 50px">{% lang warehouse_tracking_date = 'Ngày' %}</th>
            <th>{% lang warehouse_tracking_title = 'Ghi chú/Nguyên vật liệu' %}</th>
            <th style="width: 80px">{% lang warehouse_deposit = 'Nhập kho' %}</th>
            <th style="width: 80px">{% lang warehouse_withdraw = 'Xuất kho' %}</th>
            <th style="width: 80px">{% lang warehouse_inventory = 'Tồn kho' %}</th>
            <th style="width: 80px">{% lang warehouse_quantity = 'Kiểm kê' %}</th>
            <th style="width: 80px">{% lang warehouse_product_unit = 'Đơn vị' %}</th>
            {% hasperm 'warehouse/trackingdetail/edit' %}
            <th style="width: 50px">{% lang global_edit = 'Sửa' %}</th>
            {% endperm %}
            {% hasperm 'warehouse/trackingdetail/delete' %}
            <th style="width: 50px">{% lang global_delete = 'Xoá' %}</th>
            {% endperm %}
        </tr>
    </thead>
    <tbody>
    {% for trackingTime in warehouseStatistic.trackingTimes %}
        <tr>
            <td style="width: 50px">{{ trackingTime.getId }}</td>
            <td>{{ trackingTime.getDate|date('d/m/Y') }}</td>
            <td id="tracking-time-note-{{ trackingTime.getId }}">{{ trackingTime.getNote }}</td>
            <td colspan=5>
                <button data-id="{{ trackingTime.getId }}" id="tracking-time-btn-save-{{ trackingTime.getId }}" type="button" class="tracking-time-btn-save btn btn-info" style="display: none"><i class="fa fa-save"></i></button>
                <span id="tracking-time-message-{{ trackingTime.getId }}"></span>
            </td>
            {% hasperm 'warehouse/trackingdetail/edit' %}
            <td>
                {% if not trackingTime.getLocked or ADMIN.hasPermission('pos/owner') %}
                <button id="tracking-time-btn-edit-{{ trackingTime.getId }}" data-id="{{ trackingTime.getId }}" data-note="{{ trackingTime.getNote }}" type="button" class="tracking-time-btn-edit btn btn-info"><i class="fa fa-edit"></i></button>
                <button id="tracking-time-btn-cancel-{{ trackingTime.getId }}" data-id="{{ trackingTime.getId }}" type="button" class="tracking-time-btn-cancel btn btn-default" title="{% lang global_cancel = 'Bỏ qua' %}" style="display: none;"><i class="fa fa-reply"></i></button>
                {% endif %}
            </td>
            {% endperm %}
            {% hasperm 'warehouse/trackingdetail/delete' %}
            <td>
                {% if not trackingTime.getLocked or ADMIN.hasPermission('pos/owner') %}
                <button type="button" class="btn btn-danger" title="{% lang noedit warehouse_tracking_time_delete_title = 'Xoá toàn bộ lần ghi nhận này' %}" data-title="{% lang noedit global_date  = 'Ngày' %} {{ trackingTime.getDate|date('d/m/Y') }} (#{{ trackingTime.getId }})" data-url="{{ MODULE_URL }}trackingtime/delete/{{ trackingTime.getId }}" data-toggle="modal" data-target="#modal-confirm" data-confirm-title="{% lang noedit warehouse_tracking_time_delete_confirm_title = 'Bạn có chắc muốn xoá ghi nhận này' %}" data-message="{% lang noedit warehouse_tracking_time_delete_message = 'Toàn bộ các ghi nhận này bao gồm sản phẩm liên quan sẽ bị xoá khỏi hệ thống' %}"><i class="fa fa-close"></i></button>
                {% endif %}
            </td>
            {% endperm %}
        </tr>
        {% for trackingItem in trackingTime.trackingItems %}
        <tr>
            <td colspan="2"><p id="tracking-item-message-{{ trackingItem.getId }}" align="right"></p></td>
            <td>
                <input placeholder="{% lang warehouse_tracking_item_note_placeholder = 'Nhập vào ghi chú' %}" id="tracking-item-note-input-{{ trackingItem.getId }}" type="text" class="form-control" value="{{ trackingItem.getNote }}" style="display: none" />
                <i>{{ trackingItem.tracking.getProductTitle }}</i>
                <p id="tracking-item-note-{{ trackingItem.getId }}" class="help-block">{{ trackingItem.getNote }}</p>
            </td>
            <td align="right" id="tracking-item-deposit-{{ trackingItem.getId }}">{{ trackingItem.getDeposit|number_format }}</td>
            <td align="right" id="tracking-item-withdraw-{{ trackingItem.getId }}">{{ trackingItem.getWithdraw|number_format }}</td>
            <td align="right" id="tracking-item-inventory-{{ trackingItem.getId }}">{{ trackingItem.getInventory|number_format }}</td>
            <td align="right" id="tracking-item-quantity-{{ trackingItem.getId }}">{{ trackingItem.getQuantity|number_format }}</td>
            <td>{{ trackingItem.tracking.unit.getTitle }}</td>
            {% hasperm 'warehouse/trackingdetail/edit' %}
            <td>
                {% if not trackingTime.getLocked or ADMIN.hasPermission('pos/owner') %}
                <button id="tracking-item-btn-edit-{{ trackingItem.getId }}" data-id="{{ trackingItem.getId }}" data-inventory="{{ trackingItem.getInventory }}" data-quantity="{{ trackingItem.getQuantity }}" data-withdraw="{{ trackingItem.getWithdraw }}" data-deposit="{{ trackingItem.getDeposit }}" type="button" class="tracking-item-btn-edit btn btn-info"><i class="fa fa-edit"></i></button>
                <button id="tracking-item-btn-save-{{ trackingItem.getId }}" data-id="{{ trackingItem.getId }}" type="button" class="tracking-item-btn-save btn btn-info" style="display: none;"><i class="fa fa-save"></i></button>
                {% endif %}
            </td>
            {% endperm %}
            {% hasperm 'warehouse/trackingdetail/delete' %}
            <td>
                {% if not trackingTime.getLocked or ADMIN.hasPermission('pos/owner') %}
                <button id="tracking-item-btn-delete-{{ trackingItem.getId }}" type="button" class="btn btn-danger" title="{% lang noedit warehouse_tracking_item_delete_title = 'Xoá ghi nhận nguyên vật liệu này' %}" data-title="{{ trackingItem.tracking.getProductTitle }} (#{{ trackingTime.getId }} - {{ trackingTime.getDate|date('d/m/Y') }})" data-url="{{ MODULE_URL }}trackingitem/delete/{{ trackingItem.getId }}" data-toggle="modal" data-target="#modal-confirm" data-confirm-title="{% lang noedit warehouse_tracking_item_delete_confirm_title = 'Bạn có chắc muốn xoá ghi nhận cho nguyên vật liệu này' %}" data-message="{% lang noedit warehouse_tracking_item_delete_message = 'Ghi nhận cho nguyên vật liệu này sẽ bị xoá khỏi hệ thống' %}"><i class="fa fa-close"></i></button>
                <button id="tracking-item-btn-cancel-{{ trackingItem.getId }}" data-id="{{ trackingItem.getId }}" class="tracking-item-btn-cancel btn btn-default" style="display: none;"><i class="fa fa-reply"></i></button>
                {% endif %}
            </td>
            {% endperm %}
        </tr>
        {% endfor %}
    {% endfor %}
    </tbody>
</table>
