{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap-daterangepicker/daterangepicker.css">
<link rel="stylesheet" href="{{ ADMIN_THEME_URL }}assets/css/erp.css">
<style type="text/css">
#pos-header-options { z-index: 999; position: absolute; left: 200px; top: 10px; }
@media (max-width: 991px) {
    #pos-header-options { top: 44px; left: 15px; }
    .content-header>.breadcrumb { display: none; }
    .content { margin-top: 20px; }
}
@media (max-width: 720px) {
    #pos-header-options .form-group { max-width: 300px; }
}
@media (max-width: 420px) {
    .content { margin-top: 65px; }
}
#sales-chart-legend { text-align: center; }
#sales-chart-legend ul { display: inline-block; padding-top: 20px; list-style: none; }
#sales-chart-legend ul li { width: 140px; text-align: left; float: left; margin-bottom: 10px; padding-right: 10px; }
#sales-chart-legend ul li span { display: inline-block; width: 40px; margin-right: 5px; }
#sales-chart-legend ul li:first-child span { vertical-align: middle; height: 3px; }
</style>
{% endblock %}
{% block header %}{% lang pos_index_header = 'Quản lý cửa hàng' %}{% endblock %}
{% block header_extends %}
<div id="pos-header-options">
    <div class="row">
        <div class="col-lg-4 col-md-5 col-sm-5 col-xs-12 form-group">
            <div class="input-group">
                <div class="input-group-addon">
                    {% lang pos_title = 'Cửa hàng' %}:
                </div>
                <select data-placeholder="{% lang pos_view_all = 'Tất cả' %}" id='pos-view-pos' class="form-control vs-select">
                    <option></option>
                    {% if pos.getId %}<option value="{{ pos.getId }}" selected>{{ pos.getTitle }}</option>{% endif %}
                </select>
            </div>
        </div>
        <div class="col-lg-4 col-md-5 col-sm-5 col-xs-12 form-group">
            <div class="input-group">
                <div class="input-group-addon">
                     <i class="fa fa-calendar"></i>
                </div>
               <input id="pos-view-date" class="form-control" type="text" placeholder="{% lang noedit accounting_transaction_date_today = "Hôm nay" %}" />
            </div>
        </div>
    </div>
</div>
{% endblock %}
{% block body %}
<div style="padding-top: 0px;">&nbsp;</div>
<div class="row">
    <div class="col-md-12">
        {% include 'Pos/statistic.header.tpl' %}
    </div>
</div>
<div class="col-lg-8">
    <div class="box box-info">
        <div class="box-header">
            <i class="fa fa-bar-chart-o text-light-blue"></i>
            <h3 class="box-title">{% lang pos_report_title = 'Thống kê' %}</h3>
            <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            <div class="row">
                <div class="col-md-12">
                    <p class="text-center">
                        <strong class="help-block inline">{% lang pos_sale_in_daterange = "Hoạt động bán hàng trong thời gian" %}:</strong> <strong><i>{{ dateRange.toString('dS M, Y',30) }}</i></strong>
                    </p>
                    <div class="chart" style="height: 200px;">
                        <!-- Sales Chart Canvas -->
                        <canvas id="salesChart" style="height: 180px; width: 973px;" width="973" height="180"></canvas>
                    </div>
                    <!-- /.chart-responsive -->
                </div>
                <div class="col-md-12">
                    <div id="sales-chart-legend"></div>
                </div>
            </div>
        </div><!-- .box-body -->
        <div class="box-footer text-red">
            {% set settingChartTotalDays = SETTING.s('pos_chart_days_total_view',31) %}
            {% if dateRange.getTotalDays > settingChartTotalDays %}<i class="fa fa-warning"></i> {% lang pos_chart_out_of_range_message = 'Khoảng thời gian bạn chọn chứa dữ liệu quá lớn để hiển thị biểu đồ. <b>Hệ thống hiển thị dữ liệu trong vòng %d ngày kể từ ngày bắt đầu.</b>' settingChartTotalDays %}{% endif %}
            {% if pos.getId %}<div class="pull-right">
                <a title='{% lang pos_view_sale_detail_title = 'Xem hoạt động bán hàng của cửa hàng' %}: {{ pos.getTitle }}' href="{{ MODULE_URL }}sale/view/{{ pos.getId }}">
                &gt; {% lang pos_view_sale_detail = 'Xem hoạt động bán hàng' %}</a>
            </div>{% endif %}
        </div>
    </div><!-- .box -->
    <div class="box box-info">
        <div class="box-header">
            <i class="fa fa-archive text-light-blue"></i>
            <h3 class="box-title">{% lang pos_warehouse = 'Kho hàng' %}</h3>
            <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            <table class="table table-bordered table-responsive table-hover table-striped">
                <thead>
                    <tr>
                        <th style="width: 50px">{% lang global_header_number = 'STT' %}</th>
                        <th>{% lang warehouse_product = 'Sản phẩm' %}</th>
                        <th style="width: 120px">{% lang warehouse_deposit = 'Nhập kho' %}</th>
                        <th style="width: 120px">{% lang warehouse_current_quantity = 'Kiểm kê tồn kho' %}</th>
                        <th style="width: 120px">{% lang warehouse_product_unit = 'Đơn vị'%}</th>
                    </tr>
                </thead>
                <tbody>
                {% for trackingRecord in warehouseStatistic.trackings %}
                    <tr>
                        <td>{{ loop.index }}</td>
                        <td>{{ trackingRecord.tracking.getProductTitle }}</td>
                        <td align="right">{{ trackingRecord.deposit|number_format }}</td>
                        <td align="right">{{ trackingRecord.quantity|number_format }}</td>
                        <td align="center">{{ trackingRecord.tracking.unit.getTitle }}</td>
                    </tr>
                {% endfor %}
                </tbody>
            </table>
        </div><!-- .box-body -->
        {% set warehouse = warehouseStatistic.warehouses|first %}
        {% if warehouse.getId %}
        <div class="box-footer">
            <div class="pull-right">
                <a title='{% lang warehouse_view_tracking_detail_title = 'Xem chi tiết thông tin kho hàng' %}: {{ warehouse.getTitle }}' href="{{ BASE_URL }}warehouse/tracking/{{ warehouse.getId }}">&gt; {% lang warehouse_view_tracking_detail = 'Xem chi tiết' %}</a>
            </div>
        </div>
        {% endif %}
    </div><!-- .box -->
</div>
<div class="col-lg-4">
    <div class="box box-info">
        <div class="box-header">
            <i class="fa fa-tasks text-light-blue"></i>
            <h3 class="box-title">{% lang pos_quantity_target = 'Chỉ tiêu sản phẩm' %}</h3>
            <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            {% set barColor = ['aqua','red','green','yellow','primary','success','warning','danger'] %}
            {% for target in saleStatistic.targets %}
                {% set saleQuantity = saleStatistic.sales.saleByTarget(target.getId).quantity %}
                {% set saleTargetQuantity = target.totalQuantityByDateRange(dateRange) %}
            <div class="progress-group">
            <span class="progress-text">{{ target.getProductTitle }}</span>
            <span class="progress-number"><b{% if saleQuantity > saleTargetQuantity %} class="text-green"{% elseif saleQuantity < saleTargetQuantity %} class="text-red"{% endif %}>{{ saleQuantity|number_format }}</b>/{{ saleTargetQuantity|number_format }}</span>

            <div class="progress sm">
              <div class="progress-bar progress-bar-{{ barColor[loop.index0 ] }}" style="width: {{ saleTargetQuantity == 0?0:(saleQuantity/saleTargetQuantity)*100 }}%"></div>
            </div>
            </div>
            <!-- /.progress-group -->
            {% endfor %}
        </div>
        {% if pos.getId %}
        <div class="box-footer">
            <div class="pull-right">
                <a title='{% lang pos_view_target = 'Xem chi tiết chỉ tiêu thiết lập của cửa hàng' %}: {{ pos.getTitle }}' href="{{ MODULE_URL }}target/{{ pos.getId }}">&gt; {% lang pos_view_target_detail = 'Xem chỉ tiêu cửa hàng' %}</a>
            </div>
        </div>
        {% endif %}
    </div>
</div>
{% endblock %}
{% block custom_js %}
{% include 'Pos/statistic.js.tpl' %}
{% endblock custom_js %}
