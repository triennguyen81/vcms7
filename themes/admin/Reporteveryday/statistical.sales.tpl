{% extends 'layout.tpl' %}
{% block custom_css %}
<style type="text/css">
 .label_customer{
    vertical-align: middle;
    display: table-cell;
}
</style>
{% endblock custom_css %}
{% block header %}{% lang reporteveryday_statistical_header = 'Thong Kết Quả Kinh Doanh' %}{% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="box">
        <div class="box-header with-border">
            <div class="box-header">{% include 'Reporteveryday/search.statistical.tpl' %}</div>
            <div class="clearfix"></div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">                                 
            <table id="treetable" class="table dataTable table-responsive table-hover table-striped">
                <thead>
                    <tr>
                    	<th>#</th> 
                    	<th>{% lang reporteveryday_store = 'Tên cửa hàng' %}</th>                        
                        <th>{% lang reporteveryday_date_input = 'Ngày nhập' %}</th>
                        <th>{% lang rreporteveryday_quantity_sell = 'Số lượng bán ra' %}</th>
                        <th>Số lượng yêu cầu</th>
                        <th>Tỷ lệ đạt</th>
                        <th>{% lang reporteveryday_money = 'Số tiền thu về' %}</th>                                        
                    </tr>
                </thead>
                <tbody>
                {% for key, row in statistical %}
                    <tr>
                        <td>{{loop.index}}</td>
                        <td>
                            {% for key, rows in list_store %}
				                {% if row.getStoresId  == key  %} 
				                    {{ rows.getName }}
				                {% endif %}   
				            {% endfor %}
                        </td>                        
                        <td>{{ row.getReportAt|date('d/m/Y H:i') }}</td>                        
                        <td class="vsnumber">{{ row.getQuantity }}</td>                                                
                        <td class="vsnumber">{{ row.getQuantityRequire }}</td>
                        <td>{{ ((row.getQuantity/row.getQuantityRequire)*100)|round(2, 'floor') }} %</td>                                            
                        <td class="vsnumber">{{ row.getMoney }}</td>                                                   
                    </tr>
                {% endfor %}
                </tbody>
            </table>
        </div><!-- .box-body -->
        <div class="box-footer">
            {% include 'partials/paging.tpl' %}
        </div>
    </div><!-- .box -->
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/date.picker.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}autonumeric/autoNumeric-min.js"></script>
<script type="text/javascript">
jQuery(function ($) {
    $(document).ready(function() {
        $('.vsnumber').autoNumeric('init');
        $('.btn-search').click(function(){            
            var from = $('#search_from').val();
            var to = $('#search_to').val();
            var store = $('#stores_id').val();
            if(to =='' || from ==''){
                alert("Please enter date before submit form");
                return false;
            }
            var url = '{{ MODULE_URL }}statistical&store=' + store + '&from='+ from + '&to=' + to;
            $(location).attr('href',url);
        });
    });
});

</script>
{% endblock custom_js %}
