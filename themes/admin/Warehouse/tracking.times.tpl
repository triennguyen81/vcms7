<table class="table table-bordered table-responsive table-hover table-striped">
    <thead>
        <tr>
            <th style="width: 50px">{% lang warehouse_tracking_date = 'Ngày' %}</th>
            <th>{% lang warehouse_tracking_note = 'Ghi chú' %}</th>
            <th style="width: 120px">{% lang warehouse_deposit = 'Nhập kho' %}</th>
            <th style="width: 120px">{% lang warehouse_current_quantity = 'Kiểm kê tồn kho' %}</th>
        </tr>
    </thead>
    <tbody>
    {% for trackingTime in warehouseStatistic.trackingTimes %}
        <tr>
            <td>{{ trackingTime.getDate|date('d/m/Y') }}</td>
            <td>{{ trackingTime.getNote }}</td>
            <td></td>
            <td></td>
        </tr>
        {% for trackingItem in trackingTime.trackingItems %}
        <tr>
            <td></td>
            <td><i>{{ trackingItem.tracking.getProductTitle }}</i></td>
            <td align="right">{{ trackingItem.getDeposit|number_format }}</td>
            <td align="right">{{ trackingItem.getQuantity|number_format }}</td>
        </tr>
        {% endfor %}
    {% endfor %}
    </tbody>
</table>
