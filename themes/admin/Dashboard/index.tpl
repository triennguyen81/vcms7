{% extends 'layout.tpl' %}
{% block custom_css %}
<!-- Date picker -->
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datepicker/datepicker3.css">
<!-- Daterange picker -->
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/daterangepicker/daterangepicker-bs3.css">
{% endblock %}
{% block header %}
{% lang frontpage_header = "Dashboard" %}
<small>
{% lang frontpage_sm_header = "Bảng điều khiển" %}
</small>
{% endblock %}
{% block body %}
<div class="row">
<div class="col-lg-12">
    {% include "Dashboard/headmenu.tpl" %}
</div>    
  <div class="col-lg-12">
      <div class="col-md-8">     
                <!-- /.box-header -->
                {% include "Dashboard/recentArticle.tpl" %}
                {% include "Dashboard/recentProduct.tpl" %}
                <!-- /.box-body -->        
      </div>
      <div class="col-lg-4">
      {% include "Dashboard/analytic.tpl" %}
        {% include "Dashboard/host.tpl" %}
      </div>  
      <div class="col-lg-4">
        {% include "Dashboard/members.tpl" %}
        {# include "Dashboard/vscontact.tpl" #}
      </div>
  </div>
</div>  
<div class="col-lg-12">
    {% include "Dashboard/news.tpl" %}
</div>
{% endblock %}
{% block custom_js %}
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
