<table class="vs-table vs-table-bordered table table-bordered table-hover table-striped">
    <thead>
        <tr>
            <th style="width: 50px">{% lang global_header_number = 'STT' %}</th>
            <th>{% lang warehouse_product = 'Sản phẩm' %}</th>
            <th style="width: 120px">{% lang warehouse_deposit = 'Nhập kho' %}</th>
            <th style="width: 120px">{% lang warehouse_withdraw = 'Xuất kho' %}</th>
            <th style="width: 120px">{% lang warehouse_inventory = 'Tồn kho' %}</th>
            <th style="width: 120px">{% lang warehouse_quantity = 'Kiểm kê' %}</th>
            <th style="width: 120px">{% lang warehouse_product_unit = 'Đơn vị'%}</th>
            <th style="width: 100px">{% lang warehouse_tracking_detail = 'Chi tiết' %}</th>
        </tr>
    </thead>
    <tbody>
    {% for trackingRecord in warehouseStatistic.trackings %}
        <tr>
            <td>{{ loop.index }}</td>
            <td><a data-target="btn-tracking-detail-{{ trackingRecord.tracking.getId }}" href="#" class="tracking-detail">{{ trackingRecord.tracking.getProductTitle }}</td>
            <td align="right">{{ trackingRecord.deposit|number_format }}</td>
            <td align="right">{{ trackingRecord.withdraw|number_format }}</td>
            <td align="right">{{ (trackingRecord.tracking.inventoryTrackingItems|first).getInventory|number_format }}</td>
            <td align="right">{{ (trackingRecord.tracking.quantityTrackingItems|first).getQuantity|number_format }}</td>
            <td align="center">{{ trackingRecord.tracking.unit.getTitle }}</td>
            <td><button id="btn-tracking-detail-{{ trackingRecord.tracking.getId }}" data-id="{{ trackingRecord.tracking.getId }}" data-expand=false type="button" class="btn-tracking-detail btn btn-info"><i class="fa fa-list"></i></button></td>
        </tr>
    {% endfor %}
    </tbody>
</table>
