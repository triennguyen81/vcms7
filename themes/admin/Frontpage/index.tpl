{% extends 'layout.tpl' %}
{% block custom_css %}
<!-- Date picker -->
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datepicker/datepicker3.css">
<!-- Daterange picker -->
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/daterangepicker/daterangepicker-bs3.css">
{% endblock %}
{% block header %}{% lang frontpage_header = "Dashboard" %} <small>{% lang frontpage_sm_header = "Bảng điều khiển" %}</small>{% endblock %}
{% block body %}
<section class="col-lg-7 connectedSortable">
    <!-- quick email widget -->
    <div class="box box-info">
        <div class="box-header">
          <i class="fa fa-envelope"></i>

          <h3 class="box-title">{% lang frontpage_quick_email = "Gửi email" %}</h3>
          <!-- tools box -->
          <div class="pull-right box-tools">
            <button type="button" class="btn btn-info btn-sm" data-widget="remove" data-toggle="tooltip" title="Remove">
              <i class="fa fa-times"></i></button>
          </div>
          <!-- /. tools -->
        </div>
        <div class="box-body">
          <form action="#" method="post">
            <div class="form-group">
              <input type="email" class="form-control" name="emailto" placeholder="{% lang noedit frontpage_emailto_placeholder = "Đến" %}:">
            </div>
            <div class="form-group">
              <input type="text" class="form-control" name="subject" placeholder="{% lang noedit frontpage_subject_placeholder = "Tiêu đề" %}">
            </div>
            <div>
              <textarea class="vcms-rte textarea"></textarea>
            </div>
          </form>
        </div>
        <div class="box-footer clearfix">
          <button type="button" class="pull-right btn btn-default" id="sendEmail">{% lang frontpage_send_email = "Gửi" %}
            <i class="fa fa-arrow-circle-right"></i></button>
        </div>
    </div>
</section>
<section class="col-lg-5">
    <!-- Calendar -->
    <div class="box box-solid bg-green-gradient">
        <div class="box-header">
          <i class="fa fa-calendar"></i>

          <h3 class="box-title">Calendar</h3>
          <!-- tools box -->
          <div class="pull-right box-tools">
            <!-- button with a dropdown -->
            <div class="btn-group">
              <button type="button" class="btn btn-success btn-sm dropdown-toggle" data-toggle="dropdown">
                <i class="fa fa-bars"></i></button>
              <ul class="dropdown-menu pull-right" role="menu">
                <li><a href="#">Add new event</a></li>
                <li><a href="#">Clear events</a></li>
                <li class="divider"></li>
                <li><a href="#">View calendar</a></li>
              </ul>
            </div>
            <button type="button" class="btn btn-success btn-sm" data-widget="collapse"><i class="fa fa-minus"></i>
            </button>
            <button type="button" class="btn btn-success btn-sm" data-widget="remove"><i class="fa fa-times"></i>
            </button>
          </div>
          <!-- /. tools -->
        </div>
        <!-- /.box-header -->
        <div class="box-body no-padding">
          <!--The calendar -->
          <div id="calendar" style="width: 100%"></div>
        </div>
        <!-- /.box-body -->
        <div class="box-footer text-black">
          <div class="row">
            <div class="col-sm-6">
              <!-- Progress bars -->
              <div class="clearfix">
                <span class="pull-left">Task #1</span>
                <small class="pull-right">90%</small>
              </div>
              <div class="progress xs">
                <div class="progress-bar progress-bar-green" style="width: 90%;"></div>
              </div>

              <div class="clearfix">
                <span class="pull-left">Task #2</span>
                <small class="pull-right">70%</small>
              </div>
              <div class="progress xs">
                <div class="progress-bar progress-bar-green" style="width: 70%;"></div>
              </div>
            </div>
            <!-- /.col -->
            <div class="col-sm-6">
              <div class="clearfix">
                <span class="pull-left">Task #3</span>
                <small class="pull-right">60%</small>
              </div>
              <div class="progress xs">
                <div class="progress-bar progress-bar-green" style="width: 60%;"></div>
              </div>

              <div class="clearfix">
                <span class="pull-left">Task #4</span>
                <small class="pull-right">40%</small>
              </div>
              <div class="progress xs">
                <div class="progress-bar progress-bar-green" style="width: 40%;"></div>
              </div>
            </div>
            <!-- /.col -->
          </div>
          <!-- /.row -->
        </div>
    </div>
    <!-- /.box -->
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
