{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ ADMIN_THEME_URL }}assets/css/erp.css">
<link rel="stylesheet" href="{{ ADMIN_THEME_URL }}Warehouse/assets/css/warehouse.css">
{% endblock %}
{% block body %}
<section class="invoice" style="max-width: 600px;">
      <!-- title row -->
      <div class="row">
        <div class="col-xs-12">
          <h2 class="page-header">
            <img height="25" src="{{ SETTING.s('global_cms_logo_mini', '') }}" /> <b class="text-red">{{ SETTING.s('global_website_name', 'Viet Solution') }}</b>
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
            Phone: {{ warehouse.getPhone }}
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
                    <td>{{ tracking.getNeededOrderQuantity(warehouse.getOrderDays)|number_format }}</td>
                    <td align="center">{{ tracking.unit.getTitle }}</td>
                </tr>
                {% endif %}
                {% endfor %}
            </tbody>
          </table>
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
<form action="{{ MODULE_URL }}printorder" method="post" target="_blank">
    <input type="hidden" name="warehouse_id" value="{{ warehouse.getId }}" />
      <div class="row">
        <!-- accepted payments column -->
        <div class="col-xs-12 form-group">
            <label>Ghi chú</label>
          <textarea name="note" placeholder="Nhập vào ghi chú, diễn giải thêm..." rows="3" class="form-control"></textarea>
        </div>
      </div>
      <!-- /.row -->
      <div class="row">
        <!-- accepted payments column -->
        <div class="col-xs-6 form-group">
            <label>Người giao</label>
          <input name="deliver" placeholder="Nhập vào họ tên người giao" class="form-control" />
        </div>
        <!-- accepted payments column -->
        <div class="col-xs-6 form-group">
            <label>Người nhận</label>
          <input name="receiver" placeholder="Nhập vào họ tên người nhận" class="form-control" />
        </div>
      </div>
      <!-- this row will not appear when printing -->
      <div class="row no-print">
        <div class="col-xs-12">
          <button type="submit" class="btn btn-primary pull-right"><i class="fa fa-print"></i> Print</button>
        </div>
      </div>
  </form>
</section>
{% endblock %}
{% block custom_js %}
{% include 'Warehouse/Order/preview.js.tpl' %}
{% endblock custom_js %}
