<table class="table table-bordered table-responsive table-hover table-striped">
    <thead>
        <tr>
            <th style="width: 50px">{% lang warehouse_tracking_date = 'Ngày' %}</th>
            <th>{% lang warehouse_tracking_note = 'Ghi chú' %}</th>
            <th style="width: 120px">{% lang warehouse_deposit = 'Nhập kho' %}</th>
            <th style="width: 120px">{% lang warehouse_current_quantity = 'Kiểm kê tồn kho' %}</th>
            <th style="width: 50px">{% lang warehouse_tracking_detail = 'Chi tiết' %}</th>
        </tr>
    </thead>
    <tbody>
    {% for trackingTime in warehouseStatistic.trackingTimes %}
        <tr>
            <td>{{ trackingTime.getDate|date('d/m/Y') }}</td>
            <td>{{ trackingTime.getNote }}</td>
            <td align="right">{{ trackingTime.deposit|number_format }}</td>
            <td align="right">{{ trackingTime.quantity|number_format }}</td>
            <td><button id="btn-tracking-time-detail-{{ trackingTime.getId }}" data-id="{{ trackingTime.getId }}" data-expand=false type="button" class="btn-tracking-time-detail btn btn-info"><i class="fa fa-list"></i></button></td>
        </tr>
    {% endfor %}
    </tbody>
</table>
