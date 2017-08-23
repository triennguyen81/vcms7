{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap-daterangepicker/daterangepicker.css">
<style type="text/css">
#pos-header-options { position: absolute; left: 200px; top: 10px; }
</style>
{% endblock %}
{% block header %}{% lang pos_index_header = 'Quản lý cửa hàng' %}{% endblock %}
{% block header_extends %}
<div id="pos-header-options">
    <div class="row">
        <div class="col-lg-3">
            <div class="input-group">
                <div class="input-group-addon">
                    Cửa hàng:
                </div>
                <select id='pos-view-pos' class="form-control vs-select">
                    <option value="">Tất cả</option>
                    {% for row in poss %}
                    <option value="{{ row.getId }}"{{ row.getId==pos.getId?' selected':'' }}>{{ row.getTitle }}</option>
                    {% endfor %}
                </select>
            </div>
        </div>
        <div class="col-lg-3">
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
{% include 'Pos/index.header.tpl' %}
<div class="col-lg-12">
    <div class="box box-info">
        <div class="box-header">
            <i class="fa fa-bar-chart-o text-light-blue"></i>
            <h3 class="box-title">{% lang pos_report_title = 'Thống kê' %}</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            <div class="col-md-8">
                  <p class="text-center">
                      Doanh số target - Doanh số thực - Chi phí - Lợi Nhuận
                      Cột & đường (Lợi nhuận)
                    <strong>Sales: 1 Jan, 2014 - 30 Jul, 2014</strong>
                  </p>
                  <div class="chart">
                    <!-- Sales Chart Canvas -->
                    <canvas id="salesChart" style="height: 180px; width: 973px;" width="973" height="180"></canvas>
                  </div>
                  <!-- /.chart-responsive -->
            </div>
            <div class="col-md-4">
                  <p class="text-center">
                    <strong>Goal Completion</strong>
                  </p>

                  <div class="progress-group">
                    <span class="progress-text">Add Products to Cart</span>
                    <span class="progress-number"><b>160</b>/200</span>

                    <div class="progress sm">
                      <div class="progress-bar progress-bar-aqua" style="width: 80%"></div>
                    </div>
                  </div>
                  <!-- /.progress-group -->
                  <div class="progress-group">
                    <span class="progress-text">Complete Purchase</span>
                    <span class="progress-number"><b>310</b>/400</span>

                    <div class="progress sm">
                      <div class="progress-bar progress-bar-red" style="width: 80%"></div>
                    </div>
                  </div>
                  <!-- /.progress-group -->
                  <div class="progress-group">
                    <span class="progress-text">Visit Premium Page</span>
                    <span class="progress-number"><b>480</b>/800</span>

                    <div class="progress sm">
                      <div class="progress-bar progress-bar-green" style="width: 80%"></div>
                    </div>
                  </div>
                  <!-- /.progress-group -->
                  <div class="progress-group">
                    <span class="progress-text">Send Inquiries</span>
                    <span class="progress-number"><b>250</b>/500</span>

                    <div class="progress sm">
                      <div class="progress-bar progress-bar-yellow" style="width: 80%"></div>
                    </div>
                  </div>
                  <!-- /.progress-group -->
                </div>
        </div><!-- .box-body -->
        <div class="box-footer">
              <div class="row">
                <div class="col-sm-3 col-xs-6">
                  <div class="description-block border-right">
                    <span class="description-percentage text-green"><i class="fa fa-caret-up"></i> 17%</span>
                    <h5 class="description-header">$35,210.43</h5>
                    <span class="description-text">TOTAL REVENUE</span>
                  </div>
                  <!-- /.description-block -->
                </div>
                <!-- /.col -->
                <div class="col-sm-3 col-xs-6">
                  <div class="description-block border-right">
                    <span class="description-percentage text-yellow"><i class="fa fa-caret-left"></i> 0%</span>
                    <h5 class="description-header">$10,390.90</h5>
                    <span class="description-text">TOTAL COST</span>
                  </div>
                  <!-- /.description-block -->
                </div>
                <!-- /.col -->
                <div class="col-sm-3 col-xs-6">
                  <div class="description-block border-right">
                    <span class="description-percentage text-green"><i class="fa fa-caret-up"></i> 20%</span>
                    <h5 class="description-header">$24,813.53</h5>
                    <span class="description-text">TOTAL PROFIT</span>
                  </div>
                  <!-- /.description-block -->
                </div>
                <!-- /.col -->
                <div class="col-sm-3 col-xs-6">
                  <div class="description-block">
                    <span class="description-percentage text-red"><i class="fa fa-caret-down"></i> 18%</span>
                    <h5 class="description-header">1200</h5>
                    <span class="description-text">GOAL COMPLETIONS</span>
                  </div>
                  <!-- /.description-block -->
                </div>
              </div>
              <!-- /.row -->
            </div>
    </div><!-- .box -->
</div>
{% endblock %}
{% block custom_js %}
{% include 'Pos/index.js.tpl' %}
{% endblock custom_js %}
