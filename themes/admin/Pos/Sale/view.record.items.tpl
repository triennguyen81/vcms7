{% set items = sale.order.items %}
{% for item in items %}
<tr class="pos-sale-item-row-{{ sale.id }} pos-sale-item-row">
    {% if loop.first %}<td rowspan="{{ items|length }}">&nbsp;</td>
    {% if showPosColumn %}<td rowspan="{{ items|length }}">&nbsp;</td>{% endif %}
    {% endif %}
    <td>{{ item.getTitle }}
        <span class="text-muted">({{ item.getSku }})</span>
    </td>
    {% hasperm 'pos/owner' %}<td align="right">$ {{ item.getPrice|number_format(2) }}</td>{% endperm %}
    <td id="detail-quantity-{{ item.getId }}" align="right">{{ item.getQuantity|number_format }}</td>
    {% hasperm 'pos/owner' %}<td id="detail-total-{{ item.getId }}" align="right">$ {{ item.getTotal|number_format(2) }}</td>{% endperm %}
    <td colspan=2>
        <button data-id="{{ item.getId }}" style="display: none" id="btn-detail-save-{{ item.getId }}" class="btn-detail-save btn btn-info"><i class="fa fa-save"></i></button>
        <span id="detail-message-{{ item.getId }}"></span>
    </td>
    <td>
        {% hasperm 'pos/sale/edit' %}
        {% if not sale.isLocked or ADMIN.hasPermission('pos/owner') %}
        <button id="detail-btn-edit-{{ item.getId }}" title="{% lang pos_sale_btn_save_detail_title = 'Lưu chỉnh sửa' %}" data-quantity="{{ item.getQuantity }}" data-id="{{ item.getId }}" class="sale-detail-btn-edit btn btn-info"><i class="fa fa-edit"></i></button>
        <button data-id="{{ item.getId }}" class="detail-btn-cancel btn btn-default" id="detail-btn-cancel-{{ item.getId }}" title="{% lang noedit global_cancel = 'Bỏ qua' %}" style="display: none;"><i class="fa fa-reply"></i></button>
        {% endif %}
        {% endperm %}
    </td>
    {% hasperm 'pos/sale/delete' %}
    <td>
        {% if not sale.isLocked or ADMIN.hasPermission('pos/owner') %}
        <button type="button" class="btn btn-danger" title="{% lang noedit pos_order_detail_delete_title = 'Xoá sản phẩm trong ghi nhận bán hàng này' %}" data-title="{{ item.getProductTitle }}" data-url="{{ MODULE_URL }}sale/deletedetail/{{ item.getId }}" data-toggle="modal" data-target="#modal-confirm" data-confirm-title="{% lang noedit pos_order_detail_delete_confirm_title = 'Bạn có chắc muốn xoá sản phẩm này' %}" data-message="{% lang noedit pos_order_detail_delete_message = 'Sản phẩm này sẽ bị xoá khỏi hoạt động bán hàng' %}"><i class="fa fa-close"></i></button>
        {% endif %}
    </td>
    {% endperm %}
</tr>
{% endfor %}
{# Hiển thị thêm chi tiết cho khi bấm vào từng ngày #}
