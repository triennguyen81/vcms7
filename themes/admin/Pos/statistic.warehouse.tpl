<div class="box box-info">
    <div class="box-header">
        <i class="fa fa-archive text-light-blue"></i>
        <h3 class="box-title">{% lang pos_warehouse = 'Kho hàng' %}</h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
        </div>
    </div>
    <!-- /.box-header -->
    <div class="box-body table-responsive">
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
                </tr>
            </thead>
            <tbody>
            {% for trackingRecord in warehouseStatistic.trackings %}
                <tr>
                    <td>{{ loop.index }}</td>
                    <td>{{ trackingRecord.tracking.getProductTitle }}</td>
                    <td align="right">{{ trackingRecord.deposit|number_format }}</td>
                    <td align="right">{{ trackingRecord.withdraw|number_format }}</td>
                    <td align="right">{{ (trackingRecord.tracking.inventoryTrackingItems|first).getInventory|number_format }}</td>
                    <td align="right">{{ (trackingRecord.tracking.quantityTrackingItems|first).getQuantity|number_format }}</td>
                    <td align="center">{{ trackingRecord.tracking.unit.getTitle }}</td>
                </tr>
            {% endfor %}
            </tbody>
        </table>
    </div><!-- .box-body -->
    {% set warehouse = warehouseStatistic.warehouses|first %}
    <div class="box-footer">
        <div class="pull-right">
            {% if warehouse.getId %}<a title='{% lang warehouse_view_tracking_detail_title = 'Xem chi tiết thông tin kho hàng' %}: {{ warehouse.getTitle }}' href="{{ BASE_URL }}warehouse/tracking/{{ warehouse.getId }}">&gt; {% lang warehouse_view_tracking_detail = 'Xem chi tiết' %}</a>
            {% else %}<a title='{% lang warehouse_view_list = 'Xem chi tiết kho hàng' %}' href="{{ BASE_URL }}warehouse">&gt; {% lang warehouse_view_list = 'Xem danh sách kho hàng' %}</a>{% endif %}
        </div>
    </div>
</div><!-- .box -->
