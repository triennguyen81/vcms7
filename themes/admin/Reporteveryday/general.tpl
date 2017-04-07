{% extends 'layout.tpl' %}
{% block custom_css %}
<style type="text/css">
 .label_customer{
    vertical-align: middle;
    display: table-cell;
}
.selectbox{
	width: 330px !important;
	text-align: right !important;
    margin-top: 10px !important;
    margin-right: 10px !important;
}
</style>	
{% endblock custom_css %}
{% block header %}&nbsp{% endblock %}
{% block body %}

<div class="col-md-12">
	<div class="box">
		<div class="box-header with-border">
			<div class="row">{% include 'Reporteveryday/search.generaldate.tpl' %}</div>
			<div class="row">{% include 'Reporteveryday/search.generalstore.tpl' %}</div>
            <div class="clearfix"></div>
		</div>
        <div class="box-body table-responsive no-padding">
            <div class="col-md-2">
                QUẢN LÝ BÁN HÀNG
                <span class="vsnumber">{{totalSale}}</span>
            </div>
            <div class="col-md-10">
                <table id="treetable" class="table dataTable table-responsive table-hover table-striped">
                    <thead>
                        <tr>
                            <th>#</th> 
                            <th>{% lang global_product_name = 'Sản phẩm' %}</th>                        
                            <th>{% lang reporteveryday_quantity_require = 'Số lượng qui định phải bán'%}</th>
                            <th>{% lang purchase_quanlity_propose = 'Số lượng manager đề xuất' %}</th>
                            <th>{% lang reporteveryday_quantity_sell = 'Số lượng bán ra' %}</th>
                            <th>{% lang reporteveryday_price = 'Giá bán'%}</th>
                            <th>{% lang reporteveryday_sales = 'Doanh số' %}</th>                                        
                        </tr>
                    </thead>
                    <tbody>
                        {% for key, row in salemanager %}
                        {% set price = row.getPrice / row.getQuantity %}
                        {% set total = total + row.getPrice %}
                        <tr>
                            <td>{{loop.index}}</td>
                            <td>{{products[row.getProductId].getTitle}}</td>
                            <td class="vsnumber">{{row.getQuantityRequire}}</td>
                            <td class="vsnumber">{{proposes[row.getProductId].getQuantity}}</td>
                            <td class="vsnumber">{{row.getQuantity}}</td>
                            <td>
                                <ul class="list-inline">
                                {% set infoPrice = '' %}
                                {% for key, value in parsePriceProduct[row.getProductId] %}
                                    {% set infoPrice = infoPrice ~ value['start_date']|date('d/m/Y')  ~ '-' ~ value['end_date']|date('d/m/Y') ~ ' : ' ~  value['price']  ~ '<br>' %}
                                {% endfor %}
                                    <li><a href="#" data-toggle="tooltip" data-placement="top" data-html="true" title="{{infoPrice}}"><span class="vsnumber">{{price}}</span></a></li>
                                </ul>
                            </td>
                            <td class="vsnumber">{{row.getPrice}}</td>
                        </tr>
                        {% endfor %}
                    </tbody>
                </table>
            </div>
        </div>
	</div>

    <div class="box">
        <div class="box-header with-border">
            <div class="row">{% include 'Reporteveryday/search.generaldate.tpl' %}</div>
            <div class="row">{% include 'Reporteveryday/search.generalstore.tpl' %}</div>
            <div class="clearfix"></div>
        </div>
        <div class="box-body table-responsive no-padding">
            <div class="col-md-2">
                QUẢN LÝ ĐẶT HÀNG
                <span class="vsnumber">{{totalSale}}</span>
            </div>
            <div class="col-md-10">
                <table id="treetable" class="table dataTable table-responsive table-hover table-striped">
                    <thead>
                        <tr>
                            <th>#</th> 
                            <th>{% lang reporteveryday_material_tilte = 'Tên nguyên liệu' %}</th>                        
                            <th>{% lang reporteveryday_material_inventory = 'Tồn kho'%}</th>
                            <th>{% lang reporteveryday_material_order = 'Số lượng đặt'%}</th>
                            <th>{% lang reporteveryday_material_ring = 'Số lượng nhận thực tế'%}</th>
                            <th>{% lang reporteveryday_material_unit = 'Đơn vị(Kg/Cái)'%}</th>                                        
                        </tr>
                    </thead>
                    <tbody>
                        {% for key, row in purchesOrder %}
                        {% set price = row.getPrice / row.getQuantity %}
                        {% set total = total + row.getPrice %}
                        <tr>
                            <td>{{loop.index}}</td>
                            <td>{{products[row.getProductId].getTitle}}</td>
                            <td class="vsnumber">{{row.getQuantityRequire}}</td>
                            <td class="vsnumber">{{proposes[row.getProductId].getQuantity}}</td>
                            <td class="vsnumber">{{row.getQuantity}}</td>
                            <td class="vsnumber">{{price}}</td>
                        </tr>
                        {% endfor %}
                    </tbody>
                </table>
            </div>
        </div>
    </div>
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
            var url = '{{ MODULE_URL }}general&store=' + store + '&from='+ from + '&to=' + to;
            $(location).attr('href',url);
        });
    });
});

</script>
{% endblock custom_js %}