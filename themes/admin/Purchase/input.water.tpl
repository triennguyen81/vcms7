{% extends 'layout.tpl' %}
{% block custom_css %}
<style type="text/css">
    .title_quanlity{
        text-align: right;
   }
   .title_unit{
        text-align: right;
   }


</style>
{% endblock custom_css %}
{% block header %}{% lang purchase_header_input = 'Quản lý nhập hàng' %}{% endblock %}
{% block body %}
<div class="col-md-6">
    <!-- Default box -->
    <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}order" method="post" enctype="multipart/form-data">
    <div style="display: none">
        <input type="hidden" name="purchases_type" id="purchases_type" value="4">
    </div>
    <div class="box">
        <div class="box-header with-border">
            <i class="fa fa-plus-circle text-light-blue text-light-red"></i>
            <h3 class="box-title">
                {% lang purchase_create_title = 'Đặt hàng mới' %}
            </h3>
            <div id="sticker" class="pull-right">
                <div class="pull-right btn-group">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</button>
                    <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL ~ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) }}'"><i class="fa fa-reply"></i> {% lang global_cancel = 'Bỏ qua' %}</button>
                </div>
            </div>
        </div><!-- .box-header -->
        <div class="box-body">
            <div class="form-group col-sm-6">
                <label for="title">{% lang purchase_select_store = 'Chọn cửa hàng' %}
                <small class="label bg-red">{% lang purchase_required = 'Bắt buộc' %}</small></label>
                <select class="form-control" id="stores_id" name="stores_id">
                    <option value="">--Select store--</option>
                    {% for key, row in list_store %}
                    <option value="{{ row.getId }}">{{ row.getName }}</option>
                    {% endfor %}
                </select>
            </div>
            <div class="form-group col-sm-6">
            	<label for="title">{% lang purchase_select_water = 'Nhập nước uống' %}<small class="label bg-red">{% lang purchase_required = 'Bắt buộc' %}</small></label>
            	<select class="form-control" id="product" name="product">
                    <option value="">--Select product--</option>
                    {% for key, row in list_product %}
                    <option value="{{ row.getId }}">{{ row.getTitle }}</option>
                    {% endfor %}
                </select>
            </div>
            <div class="form-group">
            	<table id="table_add_product" class="table table-striped table-bordered" cellspacing="0" width="100%">
            		<thead>
				    	<tr>
					        <th>{% lang global_product_name = 'Tên sản phẩm' %}</th>
					        <th>{% lang purchase_product_price = 'Đơn giá' %}</th>
					        <th>{% lang global_product_quanlity = 'Số lượng' %}</th>
                            <th>{% lang global_product_unit = 'Đơn vị' %}</th>
					        <th>{% lang purchase_money = 'Thành tiền' %}</th>
					        <th>{% lang global_product_remove = 'Xóa' %}</th>
				        </tr>
				    </thead>
				    <tbody></tbody>
            	</table>
            </div>
        </div><!-- .box-body -->

    </div>
    </form>
    <!-- /.box -->
</div>
<div class="col-md-6">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang purchase_list_input = 'Danh sách nhập hàng' %}</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            {% include 'Purchase/purchase_list.tpl' %}
        </div>
        <!-- /.box-body -->
    </div>
    <!-- /.box -->
</div>

{% endblock %}
{% block custom_js %}
{% include 'Purchase/form.js.tpl' %}
<script type="text/javascript">

    $('#stores_id').on('change',function(){
        blockPage();
        var storeId = $(this).val();
        var url = '{{ MODULE_URL }}getPurchaseInputOrderAuto';
        $.get(url,{ storeId: storeId})
        .done(function(data) {
            jsonData = JSON.parse(data);
            $('#table_add_product tbody').html('');
            for (var i = 0; i < jsonData.length; i++) {
                var str = $('#templateAddProduct').html();
                str = str.replace(/{ID}/g,jsonData[i].product_id);
                str = str.replace(/{TITLE}/g,jsonData[i].title);
                str = str.replace(/{PRICE}/g,jsonData[i].price);
                str = str.replace(/{DVT}/g,jsonData[i].dvt);
                str = str.replace(/{QUANTITY}/g,jsonData[i].quantity);
                str = str.replace(/{TOTAL}/g,jsonData[i].price * jsonData[i].quantity);
                $('#table_add_product tbody').append(str);
            }
            $('#table_add_product tbody').find('.vsnumber').autoNumeric('init');
        })
        .fail(function( jqXHR, textStatus ) {
            notie.alert(3, "Request failed: " + textStatus,3 );
        });
        unBlockPage();
    })

</script>
{% endblock custom_js %}
