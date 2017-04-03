{% extends 'layout.tpl' %}
{% block header %}{% lang reporteveryday_header_barchart = 'Biểu đồ thống kê doanh số' %}{% endblock %}
{% block custom_css %}
<style type="text/css">
#sticker{
    right: 21px;
}
.sticky-wrapper{
    width: 150px
}
.datepicker[readonly] {
    background-color: #fff;
}
.label_customer{
    vertical-align: middle;
    display: table-cell;
}
</style>
{% endblock custom_css %}
{% block body %}
<div class="col-md-12">
    <div class="box box-info">
        <div class="box-header with-border">
            <div class="box-header">{% include 'Reporteveryday/search.bar.tpl' %}</div>
            <div class="clearfix"></div>
        </div>
        <div class="box-body">
            <div class="nav-tabs-custom">
                <ul class="nav nav-tabs">
                        <li class="active">
                            <a id="tab-barchart_branch" href="#barchart_branch" data-toggle="tab">{% lang reporteveryday_barchart_branch = 'Chi nhánh cửa hàng' %}</a>
                        </li>

                        <li>
                            <a href="#barchart_compare" data-toggle="tab">{% lang reporteveryday_barchart_compare = 'Thực tế/Chỉ tiêu' %}</a>
                        </li>

                        <li>
                            <a href="#barchart_company" data-toggle="tab">{% lang reporteveryday_barchart_company = 'Toàn công ty' %}</a>
                        </li>                        
                    </ul><!-- .nav nav-tabs -->
                    <div class="tab-content">
                        <div id="barchart_branch" class="tab-pane active">
                            <canvas id="myChart"></canvas>
                        
                        </div>

                        <div id="barchart_compare" class="tab-pane">
                            <canvas id="myChart_compare"></canvas>
                        </div>
                        <div id="barchart_company" class="tab-pane">                            
                            <canvas id="myChart_company"></canvas>
                        </div>
                    </div><!-- .tab-content -->
            </div>
        </div>
        <div class="box-footer"></div><!-- .box-footer-->
    </div>
</div>

{% endblock %}
{% block custom_js %}
{% include 'partials/date.picker.tpl' %}
{% include 'partials/chart_sales.tpl' %}
{% include 'Product/form.js.tpl' %}

<script type="text/javascript">
jQuery(function ($) {
    $(document).ready(function() {
        
        $('.btn-search').click(function(){            
            var from = $('#search_from').val();
            var to = $('#search_to').val();
            if(to =='' || from ==''){
                alert("Please enter date before submit form");
                return false;
            }
            var url = '{{ MODULE_URL }}barchart&from='+ from + '&to=' + to;
            $(location).attr('href',url);
        });
    });
});

</script>
{% endblock custom_js %}

