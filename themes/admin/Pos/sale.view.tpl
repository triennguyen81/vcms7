{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap-daterangepicker/daterangepicker.css">
<style type="text/css">
.vs-header-filter {
    display: inline-block;
    float: none;
}
</style>
{% endblock %}
{% block header %}{% lang pos_index_header = 'Quản lý cửa hàng' %}{% endblock %}
{% block body %}
<div class="col-lg-12" style="max-width: 1000px">
    <div class="box box-info">
        <div class="box-header">
            <i class="fa fa-list text-light-blue"></i>
            <h3 class="box-title">{% lang pos_sale_view_title = 'Hoạt động bán hàng' %}</h3>
            <div class="col-lg-9 pull-right">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="input-group">
                            <div class="input-group-addon">
                                Cửa hàng:
                            </div>
                            <select id='pos-sale-view-pos' class="form-control vs-select">
                                {% for row in poss %}
                                <option value="{{ row.getId }}"{{ row.getId==pos.getId?' selected':'' }}>{{ row.getTitle }}</option>
                                {% endfor %}
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="input-group">
                            <div class="input-group-addon">
                                 <i class="fa fa-calendar"></i>
                            </div>
                           <input id="pos-sale-view-date" name="from" value="{{ dateFrom }}" class="date-picker form-control" type="text" placeholder="{% lang noedit accounting_transaction_date_today = "Hôm nay" %}" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            <table class="table table-bordered table-responsive table-hover table-striped">
                <thead>
                    <tr>
                        <th style="width: 50px" rowspan="2">{% lang global_header_number = 'STT' %}</th>
                        <th rowspan="2">{% lang pos_target_product = 'Sản phẩm' %}</th>
                        <th colspan="2">Số lượng</th>
                        <th colspan="2">Doanh số</th>
                        <th rowspan="2" style="width: 50px">Chi tiết</th>
                    </tr>
                    <tr>
                        <th style="width: 80px">Thực tế</th>
                        <th style="width: 80px">Chỉ tiêu</th>
                        <th style="width: 100px">Thực tế</th>
                        <th style="width: 100px">Chỉ tiêu</th>
                    </tr>
                </thead>
                <tbody>
                {% for target in saleStatistic.targets %}
                    <tr>
                        <td>{{ loop.index }}</td>
                        <td>{{ target.getProductTitle }}</td>
                        <td align="right">{{ saleStatistic.sale(target.getId).quantity }}</td>
                        <td align="right">{{ target.totalQuantityTargetByDateRange(dateRange)|number_format }}</td>
                        <td align="right">{{ saleStatistic.sale(target.getId).total|number_format(2) }}</td>
                        <td align="right">{{ target.totalSalesTargetByDateRange(dateRange)|number_format(2) }}</td>
                        <td><button data-id="{{ target.getId }}" data-expand=false type="button" class="btn-sale-detail btn btn-info"><i class="fa fa-list"></i></button></td>
                    </tr>
                {% endfor %}
                </tbody>
            </table>
        </div><!-- .box-body -->
    </div><!-- .box -->
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
{% include 'Pos/sale.view.js.tpl' %}
{% endblock custom_js %}
