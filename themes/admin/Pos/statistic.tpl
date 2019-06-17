{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap-daterangepicker/daterangepicker.css">
<link rel="stylesheet" href="{{ ADMIN_THEME_URL }}assets/css/erp.css">
<link rel="stylesheet" href="{{ ADMIN_THEME_URL }}Pos/assets/css/statistic.css">
{% endblock %}
{% block header %}{% lang pos_index_header = 'Quản lý cửa hàng' %}{% endblock %}
{% block header_extends %}
{% include 'Pos/statistic.header.extend.tpl' %}
{% endblock %}
{% block body %}
<div style="padding-top: 0px;">&nbsp;</div>
<div id="pos-summary" class="row">
    <div class="col-md-12">
        {% include 'Pos/statistic.header.tpl' %}
    </div>
</div>
{% hasperm 'pos/owner' %}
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
                        <strong class="help-block inline">{% lang pos_sale_in_daterange = 'Hoạt động bán hàng trong thời gian' %}:</strong> <strong><i>{{ dateRange.toString('dS M, Y',30) }}</i></strong>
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
            <div class="pull-right">
                <a title='{% lang pos_view_sale_detail_title = 'Xem hoạt động bán hàng của cửa hàng' %}: {{ pos.getTitle }}' href="{{ MODULE_URL }}sale/view/{{ pos.getId }}">
                &gt; {% lang pos_view_sale_detail = 'Xem hoạt động bán hàng' %}</a>
            </div>
        </div>
    </div><!-- .box -->
    {% include 'Pos/statistic.warehouse.tpl' %}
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
        <div class="box-footer">
            <div class="pull-right">
                <a title="{% lang pos_sale_view_target = 'Xem chi tiết bán hàng theo chỉ tiêu' %}{{ pos.getId?': '~pos.getTitle }}" href="{{ BASE_URL }}pos/sale/view/{{ pos.getId }}&view=target">&gt; {% lang pos_sale_view_target = 'Xem chi tiết bán hàng theo chỉ tiêu' %}</a>
            </div>
        </div>
    </div>
</div>
{% endperm %}
{% endblock %}
{% block custom_js %}
{% include 'Pos/statistic.js.tpl' %}
{% endblock custom_js %}
