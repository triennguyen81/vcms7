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
.bg-left{
    background-color: #aaa;
    text-align: center;
    padding-top: 20px ;
    padding-bottom: 240px;
}
.box-chose .title{
    font-size: 22px;
    color: #000; 
    font-weight: 500;
    text-transform: uppercase;
}
.box-chose .title:after{
    content: '';
    display: inline-block;
    width: 100px;
    height: 3px;
    background-color:#000;
    margin-top: 10px;
}
.box-chose .vsnumber{
    font-size: 14px;
    color: #000; 
}

</style>	
{% endblock custom_css %}
{% block header %}&nbsp{% endblock %}
{% block body %}

<div class="col-md-12">
	<div class="box box-chose">
		
        <div class="box-body table-responsive no-padding">
            <div class="col-md-3 col-sm-3 col-xs-12 bg-left">
                <h3 class="title">QUẢN LÝ BÁN HÀNG</h3>
                <span class="vsnumber">{{totalSale}}</span>
            </div>
            <div class="col-md-9 col-sm-9 col-xs-12">
                <div class="box-header with-border">
                    <div class="row">
                        <div id="datepicker" class="pull-right col-md-12">
                            <div class="pull-right col-md-1">
                                <button type="button" class="btn btn-primary btn-search-sell">
                                {% lang article_search = 'Lọc' %}
                                </button>
                            </div>
                            <div class="pull-right col-md-4">    
                                <div class="input-group">
                                    <label for="title" class="label_customer">Đến ngày</label>
                                    <div class="input-group-addon">
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                    <input id="search_to_sell" readonly name="search_to" type="text" class="form-control datepicker" value="{{ filters.to|date('d/m/Y') }}"/>
                                </div>
                            </div>
                            <div class="pull-right col-md-4">
                                <div class="input-group">
                                    <label for="title" class="label_customer">Từ ngày</label>
                                    <div class="input-group-addon">
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                    <input id="search_from_sell" readonly name="search_from" type="text" class="form-control datepicker" value="{{ filters.from|date('d/m/Y') }}"/>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="pull-right">
                            <div class="input-group">
                                <select class="form-control selectbox" id="stores_id_sell" name="stores_id_sell">
                                    <option value="all">Lựa chọn cửa hàng</option>
                                    {% for key, row in store %}
                                    <option value="{{ row.getId }}"{% if storeId == row.getId %}selected{% endif %}>{{ row.getName }}</option>
                                    {% endfor %}
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                </div>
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

    <div class="box box-chose">
        
        <div class="box-body table-responsive no-padding">
            <div class="col-md-3 col-sm-3 col-xs-12 bg-left">
                <h3 class="title">QUẢN LÝ ĐẶT HÀNG</h3>
            </div>
            <div class="col-md-9 col-sm-9 col-xs-12">
                <div class="box-header with-border">
                    <div class="row">
                        <div id="datepicker" class="pull-right col-md-12">
                            <div class="pull-right col-md-1">
                                <button type="button" class="btn btn-primary btn-search-order">
                                {% lang article_search = 'Lọc' %}
                                </button>
                            </div>
                            <div class="pull-right col-md-4">    
                                <div class="input-group">
                                    <label for="title" class="label_customer">Đến ngày</label>
                                    <div class="input-group-addon">
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                    <input id="search_to_order" readonly name="search_to" type="text" class="form-control datepicker" value="{{ filters.to|date('d/m/Y') }}"/>
                                </div>
                            </div>
                            <div class="pull-right col-md-4">
                                <div class="input-group">
                                    <label for="title" class="label_customer">Từ ngày</label>
                                    <div class="input-group-addon">
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                    <input id="search_from_order" readonly name="search_from" type="text" class="form-control datepicker" value="{{ filters.from|date('d/m/Y') }}"/>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="pull-right">
                            <div class="input-group">
                                <select class="form-control selectbox" id="stores_id_order" name="stores_id_sell">
                                    <option value="all">Lựa chọn cửa hàng</option>
                                    {% for key, row in store %}
                                    <option value="{{ row.getId }}"{% if storeId == row.getId %}selected{% endif %}>{{ row.getName }}</option>
                                    {% endfor %}
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                </div>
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
                        {% for key, row in material %}
                        <tr>
                            <td>{{loop.index}}</td>
                            <td>{{row.getTitle}}</td>
                            <td class="vsnumber">Ton</td>
                            <td class="vsnumber">{{orderPurchase[row.getId].getQuantity}}</td>
                            <td class="vsnumber">{{inputPurchase[row.getId].getQuantity}}</td>
                            <td>{{row.attribute('donvi').name}}</td>
                        </tr>
                        {% endfor %}
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="box">
        <div class="box-header with-border">
            <div class="row">
                <div class="col-md-3">Báo cáo doanh số & tổng chi phí</div>
                <div class="col-md-9">
                    <div id="datepicker" class="pull-right col-md-12">
                            <div class="pull-right col-md-1">
                                <button type="button" class="btn btn-primary btn-search-sellcost">
                                {% lang article_search = 'Lọc' %}
                                </button>
                            </div>
                            <div class="pull-right col-md-4">    
                                <div class="input-group">
                                    <label for="title" class="label_customer">Đến ngày</label>
                                    <div class="input-group-addon">
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                    <input id="search_to_sellcost" readonly name="search_to" type="text" class="form-control datepicker" value="{{ filters.to|date('d/m/Y') }}"/>
                                </div>
                            </div>
                            <div class="pull-right col-md-4">
                                <div class="input-group">
                                    <label for="title" class="label_customer">Từ ngày</label>
                                    <div class="input-group-addon">
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                    <input id="search_from_sellcost" readonly name="search_from" type="text" class="form-control datepicker" value="{{ filters.from|date('d/m/Y') }}"/>
                                </div>
                            </div>
                        </div>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="box-body table-responsive no-padding">
            <div class="col-md-12">
                <table id="treetable" class="table dataTable table-responsive table-hover table-striped">
                    <thead>
                        <tr>
                            <th>#</th> 
                            <th>{% lang reporteveryday_store = 'Tên cửa hàng' %}</th>                        
                            <th>{% lang reporteveryday_money_change = 'Số tiền $' %}</th>
                            <th>{% lang reporteveryday_money_coin = 'Số tiền xu '%}</th>
                            <th>{% lang reporteveryday_cost = 'Chi phí' %}</th>
                            <th>{% lang reporteveryday_sales_require = 'Doanh số quy định'%}</th>
                            <th>{% lang reporteveryday_sale = 'Doanh số thực tế'%}</th>
                            <th align="center" style="width: 80px">{% lang reporteveryday_chart = 'Biểu đồ'%}</th>                 
                        </tr>
                    </thead>
                    <tbody>
                        {% for key, row in store %}
                        <tr>
                            <td>{{loop.index}}</td>
                            <td>{{row.getName}}</td>
                            <td class="vsnumber">{{changeMoneyStore[row.getId].getPapers}}</td>
                            <td class="vsnumber">{{changeMoneyStore[row.getId].getCoins}}</td>
                            <td class="vsnumber">{{costStore[row.getId].getValue}}</td>
                            <td class="vsnumber">{{saleStore[row.getId]['sale_require']}}</td>
                            <td class="vsnumber">{{saleStore[row.getId]['sale']}}</td>
                            <td align="center"><a class="chartDetail" data-id="{{row.getId}}"><i class="fa fa-eye"></i></a></td>
                        </tr>
                        {% endfor %}
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-12">
    
</div>
</div>

<!-- Modal -->
<div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">{% lang reporteveryday_chart_header ='Biểu đồ doanh số & chi phí' %}</h4>
      </div>
      <div class="modal-body"> </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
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
        $('.btn-search-sell').click(function(){            
            var from = $('#search_from_sell').val();
            var to = $('#search_to_sell').val();
            var store = $('#stores_id_sell').val();
            if(to =='' || from ==''){
                alert("Please enter date before submit form");
                return false;
            }
            var url = '{{ MODULE_URL }}general&store=' + store + '&from='+ from + '&to=' + to;
            $(location).attr('href',url);
        });

        $('.btn-search-order').click(function(){            
            var from = $('#search_from_order').val();
            var to = $('#search_to_order').val();
            var store = $('#stores_id_order').val();
            if(to =='' || from ==''){
                alert("Please enter date before submit form");
                return false;
            }
            var url = '{{ MODULE_URL }}general&store=' + store + '&from='+ from + '&to=' + to;
            $(location).attr('href',url);
        });

        $('.btn-search-sellcost').click(function(){            
            var from = $('#search_from_sellcost').val();
            var to = $('#search_to_sellcost').val();
            if(to =='' || from ==''){
                alert("Please enter date before submit form");
                return false;
            }
            var url = '{{ MODULE_URL }}general&from='+ from + '&to=' + to;
            $(location).attr('href',url);
        });
    });

    $('.chartDetail').on('click',function(){
            var store = $(this).attr("data-id");
            var from = $('#search_from_sellcost').val();
            var to = $('#search_to_sellcost').val();
            var url = '{{ MODULE_URL }}barchartGeneralStore';
                    
            dialog = $('#myModal').find('.modal-dialog');
            $('#myModal').css('display', 'block');
            dialog.css("width", '850');
            dialog.css("margin-top", Math.max(0, ($(window).height() - dialog.height()) / 2));
            dialog.css("margin-left", Math.max(0, ($(window).width() - dialog.width()) / 2));
            
            $.ajax({
                url: url,
                type: 'GET',
                data: {store:store,from:from,to:to},
                dataType:'html',
                success:function(data){
                    $('.modal-body').html('');
                    $('.modal-body').html(data);
                    $('#myModal').modal('show');
                }
            });
        })
});

</script>
{% endblock custom_js %}