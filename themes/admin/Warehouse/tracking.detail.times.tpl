{% for trackingTime in trackingTimes %}
{% set trackingItem = trackingTime.trackingItems|first %}
<tr class="warehouse-tracking-item-row-{{ tracking.getId }} warehouse-tracking-item-row">
    {% if loop.first %}<td rowspan="{{ trackingTimes|length }}">&nbsp;</td>{% endif %}
    <td align="right">
        <input placeholder="{% lang warehouse_tracking_item_note_placeholder = 'Nhập vào ghi chú' %}" id="tracking-item-note-input-{{ trackingItem.getId }}" type="text" class="form-control" value="{{ trackingItem.getNote }}" style="display: none" />
        {{ trackingTime.getDate|date('d/m/Y') }}
        <p id="tracking-item-note-{{ trackingItem.getId }}" class="help-block">{{ trackingItem.getNote }}</p>
    </td>
    <td align="right" id="tracking-item-deposit-{{ trackingItem.getId }}">{{ trackingItem.getDeposit }}</td>
    <td align="right" id="tracking-item-withdraw-{{ trackingItem.getId }}">{{ trackingItem.getWithdraw }}</td>
    <td align="right">{{ trackingItem.getInventory }}</td>
    <td align="right" id="tracking-item-quantity-{{ trackingItem.getId }}">{{ trackingItem.getQuantity }}</td>
    <td align="center">{{ trackingItem.tracking.unit.getTitle }}</td>
    <td>
        {% if not trackingTime.getLocked or ADMIN.hasPermission('pos/owner') %}
        {% hasperm 'warehouse/trackingdetail/edit' %}
        <button id="tracking-item-btn-edit-{{ trackingItem.getId }}" data-id="{{ trackingItem.getId }}" data-inventory="{{ trackingItem.getInventory }}" data-quantity="{{ trackingItem.getQuantity }}" data-withdraw="{{ trackingItem.getWithdraw }}" data-deposit="{{ trackingItem.getDeposit }}" type="button" class="tracking-item-btn-edit btn btn-info"><i class="fa fa-edit"></i></button>
        <button id="tracking-item-btn-save-{{ trackingItem.getId }}" data-id="{{ trackingItem.getId }}" type="button" class="tracking-item-btn-save btn btn-info" style="display: none;"><i class="fa fa-save"></i></button>
        {% endperm %}
        {% hasperm 'warehouse/trackingdetail/delete' %}
        <button id="tracking-item-btn-delete-{{ trackingItem.getId }}" type="button" class="btn btn-danger" title="{% lang noedit warehouse_tracking_item_delete_title = 'Xoá ghi nhận nguyên vật liệu này' %}" data-title="{{ trackingItem.tracking.getProductTitle }} (#{{ trackingTime.getId }} - {{ trackingTime.getDate|date('d/m/Y') }})" data-url="{{ MODULE_URL }}trackingitem/delete/{{ trackingItem.getId }}" data-toggle="modal" data-target="#modal-confirm" data-confirm-title="{% lang noedit warehouse_tracking_item_delete_confirm_title = 'Bạn có chắc muốn xoá ghi nhận cho nguyên vật liệu này' %}" data-message="{% lang noedit warehouse_tracking_item_delete_message = 'Ghi nhận cho nguyên vật liệu này sẽ bị xoá khỏi hệ thống' %}"><i class="fa fa-close"></i></button>
        {% endperm %}
        <button id="tracking-item-btn-cancel-{{ trackingItem.getId }}" data-id="{{ trackingItem.getId }}" class="tracking-item-btn-cancel btn btn-default" style="display: none;"><i class="fa fa-reply"></i></button>
        {% endif %}
    </td>
</tr>
{% endfor %}
{# Hiển thị thêm chi tiết cho khi bấm vào từng ngày #}
