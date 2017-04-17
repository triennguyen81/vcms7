{% extends 'layout.tpl' %}
{% block header %}
    {{ LANG.t(REQUEST.vs(0) ~ '_header', 'Quản lý tủ lạnh') }}
{% endblock header %}
{% block body %}
<div class="col-md-12">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue text-light-red"></i>
            <h3 class="box-title">{% lang fridge_list_detail = 'Chi tiết nhập/tồn' %}</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">                        
            <div class="col-md-12"">
                <div class="pull-right col-md-1">
                    <button type="button" class="btn btn-primary btn-search">
                    {% lang fridge_search = 'Lọc' %}
                    </button>
                </div>
                <div class="pull-right input-group col-md-2">
                    <div class="input-group-addon">
                        <i class="fa fa-calendar"></i>
                    </div>
                    <input id="date" readonly name="date" type="text" class="form-control datepicker valid" value="{{ date}}" />
                </div>
                
            </div>         
            <table id="treetable" class="table dataTable table-responsive table-hover table-striped">
                <thead>
                    <tr>
                    	<th>#</th> 
                    	<th>Hình Ảnh</th>                        
                        <th>{% lang fridge_product_name = 'Tên sản phẩm' %}</th>
                        <th>{% lang purchase_product_price = 'Đơn giá' %} </th>
                        <th>Số lượng nhập</th>
                        <th>Số lượng tồn </th>                                        
                    </tr>
                </thead>
                <tbody>
                {% for key, row in fridge %}
                    <tr>
                        <td>{{loop.index}}</td>
                        <td>
                            {% if listFiles[row['product_detai'].getId].getImageUrl %}
                                <a href="{{ listFiles[row['product_detai'].getId].getImageUrl }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ listFiles[row['product_detai'].getId].getFileName }}" title="{% lang file_view_image = 'Xem hình đầy đủ' %}">
                                    <img src="{{ listFiles[row['product_detai'].getId].getImageThumbUrl(220, 150) }}" alt="{{ listFiles[row['product_detai'].getId].getName }}" />
                                </a>
                            {% endif %}
                        </td>                        
                        <td>{{row['product_detai'].getTitle}}</td>                        
                        <td>{{row['product_detai'].getPrice}}</td>                                                
                        <td>{{row['quantity_input']}}</td>                                                
                        <td>{{row['quantity_inventory']}}</td>                        
                                            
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
<script type="text/javascript">
jQuery(function ($) {
    $(document).ready(function() {
        
        $('.btn-search').click(function(){            
            var date = $('#date').val();

            var url = '{{ MODULE_URL }}info&date='+date;
            $(location).attr('href',url);
        });
    });
});

</script>
{% endblock custom_js %}
