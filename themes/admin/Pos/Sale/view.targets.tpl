<table class="vs-table vs-table-bordered table table-bordered table-hover table-striped">
    <thead>
        <tr>
            <th style="width: 50px" rowspan="2">{% lang global_header_number = 'STT' %}</th>
            <th rowspan="2">{% lang pos_target_product = 'Sản phẩm' %}</th>
            <th colspan="2">{% lang pos_sale_quantity = 'Số lượng' %}</th>
            {% hasperm 'pos/owner' %}<th colspan="2">{% lang pos_sale = 'Doanh số' %}</th>{% endperm %}
            <th rowspan="2" style="width: 50px">{% lang pos_sale_detail = 'Chi tiết' %}</th>
        </tr>
        <tr>
            <th style="width: 80px">{% lang pos_real = 'Thực tế' %}</th>
            <th style="width: 80px">{% lang pos_target = 'Chỉ tiêu' %}</th>
            {% hasperm 'pos/owner' %}
            <th style="width: 120px">{% lang pos_real = 'Thực tế' %}</th>
            <th style="width: 120px">{% lang pos_target = 'Chỉ tiêu' %}</th>
            {% endperm %}
        </tr>
    </thead>
    <tbody>
    {% for target in saleStatistic.targets %}
        <tr>
            <td>{{ loop.index }}</td>
            <td><a data-target="target-btn-sale-detail-{{ target.getId }}" href="#" class="target-sale-detail">{{ target.getProductTitle }}</a></td>
            <td align="right">{{ saleStatistic.sales.saleByTarget(target.getId).quantity|number_format }}</td>
            <td align="right">{{ target.totalQuantityByDateRange(dateRange)|number_format }}</td>
            {% hasperm 'pos/owner' %}
            <td align="right">$ {{ saleStatistic.sales.saleByTarget(target.getId).total|number_format(2) }}</td>
            <td align="right">$ {{ target.totalSaleByDateRange(dateRange)|number_format(2) }}</td>
            {% endperm %}
            <td><button id="target-btn-sale-detail-{{ target.getId }}" data-id="{{ target.getId }}" data-expand=false type="button" class="target-btn-sale-detail btn btn-info"><i class="fa fa-list"></i></button></td>
        </tr>
    {% endfor %}
    </tbody>
    <tfoot>
        <tr>
            <td colspan=2 align="right"><b>{% lang pos_sale_total = 'Tổng cộng' %}:</b></td>
            <td align="right"><b>{{ saleStatistic.sales.totalQuantity|number_format }}</b></td>
            <td align="right"><b>{{ pos.totalQuantityTargetByDateRange(dateRange)|number_format }}</b></td>
            {% hasperm 'pos/owner' %}
            <td align="right"><b>$ {{ saleStatistic.sales.total|number_format(2) }}</b></td>
            <td align="right"><b>$ {{ saleStatistic.totalSaleTargetByDateRange(dateRange)|number_format(2) }}</b></td>
            {% endperm %}
            <td>&nbsp;</td>
        </tr>
    </tfoot>
</table>
