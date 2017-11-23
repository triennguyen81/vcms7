<table class="vs-table vs-table-bordered table table-bordered table-hover table-striped">
    <thead>
        <tr>
            <th style="width: 50px">{% lang global_header_number = 'STT' %}</th>
            <th>{% lang warehouse_product = 'Sản phẩm' %}</th>
            <th style="width: 120px">{% lang warehouse_inventory = 'Tồn kho' %}</th>
            <th style="width: 120px">{% lang warehouse_using_quantity = 'SL cần trong %s ngày tới' warehouse.getOrderDays %}</th>
            <th style="width: 120px">{% lang warehouse_order_quantity = 'SL cần đặt trong %s ngày tới' warehouse.getOrderDays %}</th>
            <th style="width: 120px">{% lang warehouse_product_unit = 'Đơn vị'%}</th>
        </tr>
    </thead>
    <tbody>
    {% for tracking in trackings %}
        <tr>
            <td>{{ loop.index }}</td>
            <td><a data-target="btn-tracking-detail-{{ tracking.getId }}" href="#" class="tracking-detail">{{ tracking.getProductTitle }}</td>
            <td align="right">{{ tracking.getInventory|number_format }}</td>
            <td align="right">{{ tracking.getNeededQuantity(warehouse.getOrderDays)|number_format }}</td>
            <td align="right"{{ tracking.isNeededOrder(warehouse.getBenchmarkDays)?' class="needed-order"' }}>{{ tracking.getNeededOrderQuantity(warehouse.getOrderDays)|number_format }}</td>
            <td align="center">{{ tracking.unit.getTitle }}</td>
        </tr>
    {% endfor %}
    </tbody>
</table>
