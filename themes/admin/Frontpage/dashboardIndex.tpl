{% extends 'layout.tpl' %}
{% block custom_css %}
<!-- Date picker -->
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datepicker/datepicker3.css">
<!-- Daterange picker -->
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/daterangepicker/daterangepicker-bs3.css">
{% endblock %}
{% block header %}{% lang frontpage_header = "Dashboard" %} <small>{% lang frontpage_sm_header = "Bảng điều khiển" %}</small>{% endblock %}
{% block body %}
<section class="content">
    <div class="row">
      
      <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="info-box">
            <span class="info-box-icon bg-aqua"><i class="ion ion-ios-gear-outline"></i></span>
            <div class="info-box-content">
              <span class="info-box-text">Total Module</span>
              <span class="info-box-number">{{totalModule}}<small> Module</small></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>

        <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="info-box">
            <span class="info-box-icon bg-red"><i class="fa fa-google-plus"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Total News</span>
              <span class="info-box-number">{{totalNew}}</span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>


        <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="info-box">
            <span class="info-box-icon bg-green"><i class="ion ion-ios-cart-outline"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Total Order</span>
              <span class="info-box-number">{{totalOrder}}</span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>


        <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="info-box">
            <span class="info-box-icon bg-yellow"><i class="ion ion-ios-people-outline"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">User Members</span>
              <span class="info-box-number">{{totalUser}}</span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>

    </div>
</section>
{% endblock %}
{% block custom_js %}
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/jQueryUI/jquery-ui.min.js"></script>
<!-- daterangepicker -->
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/daterangepicker/moment.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/daterangepicker/daterangepicker.js"></script>
<!-- datepicker -->
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datepicker/bootstrap-datepicker.js"></script>
<script src="{{ VENDOR_THEME_URL }}AdminLTE/dist/js/pages/dashboard.js"></script>
<script type="text/javascript">
$.widget.bridge('uibutton', $.ui.button);
var rteHeight = 200;
</script>
{% include "partials/rte.tpl" %}
{% endblock %}
