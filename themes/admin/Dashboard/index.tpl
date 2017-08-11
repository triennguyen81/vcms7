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
                <!-- /.box-body -->
                {% set flag = 0 %}
                {% for item in itemOrders %}
                  {% if flag == 0 %}
                    {% if item.getStatus is not empty %}
                      {% include "Dashboard/lastOrder.tpl" %} 
                      {% set flag = 1 %}
                    {% endif %}
                  {% endif %}
                {% endfor %}  
                <!-- /.box-body -->
                {% include "Dashboard/recentArticle.tpl" %}
                <!-- /.box-body -->
                {% set flag = 0 %}
                {% for item in recentProduct %}
                  {% if flag == 0 %}
                    {% if item.getTitle is not empty %}
                      {% include "Dashboard/recentProduct.tpl" %}
                      {% set flag = 1 %}
                    {% endif %}
                  {% endif %}
                {% endfor %}
                <!-- /.box-body -->  
      </div>
                
                    {% if totalOrder is not empty %}
                      {% include "Dashboard/productStatic.tpl" %}
                    {% endif %}
                 
      <div class="col-lg-4">
      <!-- /.box-right-->
        {% include "Dashboard/analytic.tpl" %}
        {% include "Dashboard/host.tpl" %}
        {% include "Dashboard/members.tpl" %}
        {# include "Dashboard/vscontact.tpl" #}
      </div>
  </div>
</div>  
<div class="col-lg-12">
  <!-- /.box-bottom-->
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
{% include 'partials/editable.tpl' %}
{% include "partials/rte.tpl" %}
{% endblock %}