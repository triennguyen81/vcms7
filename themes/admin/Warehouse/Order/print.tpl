{% extends 'print.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ ADMIN_THEME_URL }}assets/css/erp.css">
<link rel="stylesheet" href="{{ ADMIN_THEME_URL }}Warehouse/assets/css/warehouse.css">
{% endblock %}
{% block header %}{% lang warehouse_order_preview = 'Đơn đặt hàng' %}{% endblock %}
{% block body %}
<section class="invoice">
      <!-- title row -->
      <div class="row">
        <div class="col-xs-12">
          <h2 class="page-header">
            <i class="fa fa-globe"></i> {{ SETTING.s('global_website_name', 'Viet Solution') }}
            <small class="pull-right">Ngày: {{ now|date('d/m/Y') }}</small>
          </h2>
        </div>
        <!-- /.col -->
      </div>
      <!-- info row -->
      <div class="row invoice-info">
        <div class="col-sm-6 invoice-col">
          <address>
            <strong>{{ warehouse.getTitle }}</strong><br>
            {{ warehouse.getAddress }}<br>
          </address>
        </div>
        <div class="col-sm-3 invoice-col">
          <address>
            Phone: {{ warehouse.getPhone }}<br>
            Email: {{ warehouse.getEmail }}
          </address>
        </div>
      </div>
      <!-- /.row -->
      <!-- Table row -->
      <div class="row">
        <div class="col-xs-12 table-responsive">
          <table class="vs-table vs-table-bordered table table-striped">
            <thead>
            <tr>
              <th style="width: 30px;">STT</th>
              <th>Nguyên liệu</th>
              <th>Mã</th>
              <th>Số lượng</th>
              <th>Đơn vị tính</th>
            </tr>
            </thead>
            <tbody>
                {% for tracking in trackings %}
                {% if tracking.isNeededOrder(warehouse.getBenchmarkDays) %}
                <tr>
                    <td>{{ loop.index }}</td>
                    <td>{{ tracking.getProductTitle }}</td>
                    <td>{{ tracking.getProductSku }}</td>
                    <td align="right">{{ tracking.getNeededOrderQuantity(warehouse.getOrderDays)|number_format }}</td>
                    <td align="center">{{ tracking.unit.getTitle }}</td>
                </tr>
                {% endif %}
                {% endfor %}
            </tbody>
          </table>
        </div>
        <!-- /.col -->
      </div>
      {% if note is not empty %}
      <!-- /.row -->
      <div class="row">
        <!-- accepted payments column -->
        <div class="col-xs-12 form-group">
            <label>* Ghi chú</label>
          <p>{{ note }}</p>
        </div>
      </div>
      {% endif %}
      <!-- /.row -->
    </section>
{% endblock %}
