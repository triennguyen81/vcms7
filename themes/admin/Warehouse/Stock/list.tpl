<table class="vs-table vs-table-bordered table table-bordered table-hover table-striped">
    <thead>
        <tr>
            <th style="width: 50px">{% lang global_header_number = 'STT' %}</th>
            <th>{% lang warehouse_product = 'Sản phẩm' %}</th>
            <th style="width: 120px">{% lang warehouse_inventory = 'Tồn kho' %}</th>
            <th style="width: 120px">{% lang warehouse_target_quantity = 'Chỉ tiêu NVL' %}</th>
            <th style="width: 120px">{% lang warehouse_target_order = 'Chỉ tiêu Đặt hàng' %}</th>
            <th style="width: 120px">{% lang warehouse_order_quantity = 'SL cần đặt' %}</th>
            <th style="width: 120px">{% lang warehouse_product_unit = 'Đơn vị'%}</th>
        </tr>
    </thead>
    <tbody>
    {% for tracking in trackings %}
        {% set isNeededOrder = tracking.isNeededOrder(warehouse.getBenchmarkDays) %}
        <tr>
            <td>{{ loop.index }}</td>
            <td><a data-target="btn-tracking-detail-{{ tracking.getId }}" href="#" class="tracking-detail">{{ tracking.getProductTitle }}</td>
            <td align="right">{{ tracking.getInventory|number_format }}</td>
            <td align="right">{{ tracking.getNeededQuantity(warehouse.getBenchmarkDays)|number_format }}</td>
            <td align="right">{{ isNeededOrder?(tracking.getNeededQuantity(warehouse.getOrderDays)|number_format):0 }}</td>
            <td align="right"{{ isNeededOrder?' class="needed-order"' }}>{{ isNeededOrder?(tracking.getNeededOrderQuantity(warehouse.getOrderDays)|number_format):0 }}</td>
            <td align="center">{{ tracking.unit.getTitle }}</td>
        </tr>
    {% endfor %}
    </tbody>
    <tfoot>
        <tr>
            <td colspan="7" align="right"><a href="{{ MODULE_URL }}orderpreview/{{ warehouse.getId }}" class="btn btn-primary"><i class="fa fa-check"></i> {% lang warehouse_btn_order = 'Đặt hàng' %}</a></td>
        </tr>
        <tr>
            <td colspan="7">
                <b>* <u>{% lang warehouse_order_list_note = 'Ghi chú' %}:</u></b>
                <p>- <span class="needed-order">{% lang warehouse_order_red_text = 'Đỏ' %}</span>: {% lang warehouse_order_red_hint = 'Nguyên vật liệu báo động cần đặt hàng' %}</p>
            </td>
        </tr>
    </tfoot>
</table>
