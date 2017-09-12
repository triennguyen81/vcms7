{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap-daterangepicker/daterangepicker.css">
{% endblock %}
{% block header %}{% lang pos_sale_view_header = 'Hoạt động bán hàng' %}{% endblock %}
{% block body %}
<div class="col-lg-12" style="max-width: 1000px">
    <div class="box box-info">
        <div class="box-header">
            <div class="pull-right">
                <a href="{{ MODULE_URL }}all" class="btn btn-default"><i class="fa fa-reply"></i> {% lang global_back = 'Quay lại' %}</a>
            </div>
            <i class="fa fa-list text-light-blue"></i>
            <h3 class="box-title">{% lang pos_title = 'Cửa hàng' %}: {{ pos.getTitle }}</h3>
            <p class="help-block">
                {% if pos.getPhone is not empty %}<u>{% lang pos_phone = 'Điện thoại' %}</u>: {{ pos.getPhone }}{% endif %}
                {% if pos.getAddress is not empty %}- <u>{% lang pos_address = 'Địa chỉ' %}</u>: {{ pos.getAddress }}{% endif %}
                {% if pos.getEmail is not empty %}- <u>{% lang pos_email = 'Email' %}</u>: {{ pos.getEmail }}{% endif %}
            </p>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            <div class="row">
                <div class="col-md-4 col-sm-6 col-xs-5 form-group" style="min-width: 300px">
                    <div class="input-group">
                        <div class="input-group-addon">
                            {% lang pos_title = 'Cửa hàng' %}:
                        </div>
                        <select id='pos-sale-view-pos' class="form-control vs-select">
                            {% for row in poss %}
                            <option value="{{ row.getId }}"{{ row.getId==pos.getId?' selected':'' }}>{{ row.getTitle }}</option>
                            {% endfor %}
                        </select>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 col-xs-5 form-group" style="min-width: 300px">
                    <div class="input-group">
                        <div class="input-group-addon">
                             <i class="fa fa-calendar"></i>
                        </div>
                       <input id="pos-sale-view-date" class="form-control" type="text" placeholder="{% lang noedit accounting_transaction_date_today = "Hôm nay" %}" />
                    </div>
                </div>
            </div>
            <table class="table table-bordered table-responsive table-hover table-striped">
                <thead>
                    <tr>
                        <th style="width: 50px" rowspan="2">{% lang global_header_number = 'STT' %}</th>
                        <th rowspan="2">{% lang pos_target_product = 'Sản phẩm' %}</th>
                        <th colspan="2">{% lang pos_sale_quantity = 'Số lượng' %}</th>
                        <th colspan="2">{% lang pos_sale = 'Doanh số' %}</th>
                        <th rowspan="2" style="width: 50px">{% lang pos_sale_detail = 'Chi tiết' %}</th>
                    </tr>
                    <tr>
                        <th style="width: 80px">Thực tế</th>
                        <th style="width: 80px">Chỉ tiêu</th>
                        <th style="width: 120px">Thực tế</th>
                        <th style="width: 120px">Chỉ tiêu</th>
                    </tr>
                </thead>
                <tbody>
                {% for target in saleStatistic.targets %}
                    <tr>
                        <td>{{ loop.index }}</td>
                        <td><a data-target="btn-sale-detail-{{ target.getId }}" href="#" class="target-sale-detail">{{ target.getProductTitle }}</a></td>
                        <td align="right">{{ saleStatistic.sales.saleByTarget(target.getId).quantity }}</td>
                        <td align="right">{{ target.totalQuantityByDateRange(dateRange)|number_format }}</td>
                        <td align="right">$ {{ saleStatistic.sales.saleByTarget(target.getId).total|number_format(2) }}</td>
                        <td align="right">$ {{ target.totalSaleByDateRange(dateRange)|number_format(2) }}</td>
                        <td><button id="btn-sale-detail-{{ target.getId }}" data-id="{{ target.getId }}" data-expand=false type="button" class="btn-sale-detail btn btn-info"><i class="fa fa-list"></i></button></td>
                    </tr>
                {% endfor %}
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan=2 align="right"><b>{% lang pos_sale_total = 'Tổng cộng' %}:</b></td>
                        <td align="right"><b>{{ saleStatistic.sales.totalQuantity|number_format }}</b></td>
                        <td align="right"><b>{{ pos.totalQuantityTargetByDateRange(dateRange)|number_format }}</b></td>
                        <td align="right"><b>$ {{ saleStatistic.sales.total|number_format(2) }}</b></td>
                        <td align="right"><b>$ {{ saleStatistic.totalSaleTargetByDateRange(dateRange)|number_format(2) }}</b></td>
                        <td>&nbsp;</td>
                    </tr>
                </tfoot>
            </table>
        </div><!-- .box-body -->
    </div><!-- .box -->
</div>
{% endblock %}
{% block custom_js %}
{% include 'Pos/Sale/sale.view.js.tpl' %}
{% endblock custom_js %}
