<table class="vs-table vs-table-bordered table table-bordered table-hover table-striped">
    <thead>
        <tr>
            <th style="width: 50px" rowspan="2">{% lang pos_sale_date = 'Ngày' %}</th>
            {% if not pos.getId %}<th rowspan="2">{% lang pos_title = 'Cửa hàng' %}</th>{% endif %}
            <th rowspan="2">{% lang pos_sale_order_code = 'Mã đơn hàng' %}</th>
            {% hasperm 'pos/owner' %}
            <th rowspan="2">{% lang pos_sale_order_price = 'Giá' %}</th>
            {% endperm %}
            <th rowspan="2">{% lang pos_sale_order_quantity = 'Số lượng' %}</th>
            {% hasperm 'pos/owner' %}
            <th>{% lang pos_sale_total = 'Tổng cộng' %}</th>
            {% endperm %}
            <th rowspan="2">{% lang pos_sale_user = 'Người nhập' %}</th>
            <th rowspan="2">{% lang pos_sale_created_at = 'Thời gian ghi nhận' %}</th>
            <th rowspan="2" style="width: 50px">{% lang pos_sale_detail = 'Chi tiết' %}</th>
            {% hasperm 'pos/sale/delete' %}
            <th rowspan="2" style="width: 50px">{% lang global_delete = 'Xoá' %}</th>
            {% endperm %}
        </tr>
        {% hasperm 'pos/owner' %}
        <tr>
            <td align="right" class="text-blue"><b><u>$ {{ saleStatistic.sales.total|number_format(2) }}</u></b></td>
        </tr>
        {% endperm %}
    </thead>
    <tbody>
    {% for record in saleStatistic.sales.records %}
        <tr>
            <td>{{ record.date.format('d/m/Y') }}</td>
            {% if not pos.getId %}<td><a href="{{ MODULE_URL }}sale/view/{{ record.posId }}">{{ poss[record.posId].getTitle }}</a></td>{% endif %}
            <td colspan="{{ ADMIN.hasPermission('pos/owner')?3:2 }}"><a data-target="record-btn-sale-detail-{{ record.id }}" href="#" class="record-sale-detail">{{ record.order.getCode }}</a></td>
            {% hasperm 'pos/owner' %}
            <td align="right">$ {{ record.order.getTotal|number_format(2) }}</td>
            {% endperm %}
            <td>{{ record.user.getFirstName }} {{ record.user.getLastName }}</td>
            <td>{{ record.order.getCreatedAt|date('d/m/Y H:i:s') }}</td>
            <td><button id="record-btn-sale-detail-{{ record.id }}" data-id="{{ record.id }}" data-expand=false type="button" class="record-btn-sale-detail btn btn-info"><i class="fa fa-list"></i></button></td>
            {% hasperm 'pos/sale/delete' %}
            <td>
                {% if not record.isLocked or ADMIN.hasPermission('pos/owner') %}
                <button type="button" class="btn btn-danger" title="{% lang noedit pos_sale_order_delete_title = 'Xoá ghi nhận hoạt động bán hàng này' %}" data-title="{{ record.order.getCode }}" data-url="{{ MODULE_URL }}sale/delete/{{ record.id }}" data-toggle="modal" data-target="#modal-confirm" data-confirm-title="{% lang noedit pos_sale_order_delete_confirm_title = 'Bạn có chắc muốn xoá hoạt động bán hàng này' %}" data-message="{% lang noedit pos_sale_order_delete_message = 'Doanh số thống kê bán hàng sẽ bị ảnh hưởng khi xoá hoạt động bán hàng' %}"><i class="fa fa-close"></i></button>
                {% endif %}
            </td>
            {% endperm %}
        </tr>
    {% endfor %}
    </tbody>
</table>
