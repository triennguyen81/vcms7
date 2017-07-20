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
{% block header %}{% lang purchase_header_propose = 'Quản lý đề xuất thêm hàng' %}{% endblock %}
{% block body %}
<div class="col-md-7">
    <!-- Default box -->
    <form id="frm_propose" name="frm_propose" role="form" action="{{ MODULE_URL }}propose" method="post">
    <div style="display: none">
        <input type="hidden" name="purchases_type" id="purchases_type" value="3">
    </div>
    <div class="box">
        <div class="box-header with-border">
            <i class="fa fa-plus-circle text-light-blue text-light-red"></i>
            <h3 class="box-title">
                {% lang purchase_propose_create_title = 'Đề xuất thêm hàng' %}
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
                    <label for="title">{% lang reporteveryday_date = 'Chọn ngày' %}
                    <small class="label bg-red">{% lang reporteveryday_required = 'Bắt buộc' %}</small></label>
                    <div class="pull-right input-group">
                        <div class="input-group-addon">
                            <i class="fa fa-calendar"></i>
                        </div>
                        <input id="date" readonly name="date_at" type="text" class="form-control datepicker valid" value="{{ date}}" />
                    </div>
                </div>
            <div class="form-group">
            	<table id="table_add_product" class="table table-striped table-bordered" cellspacing="0" width="100%">
            		<thead>
				    	<tr>
					        <th>{% lang global_product_name = 'Tên sản phẩm' %}</th>
					        <th>{% lang purchase_product_price = 'Đơn giá' %}</th>
					        <th>{% lang purchase_quanlity_require = 'Số lượng bắt buộc' %}</th>
                            <th>{% lang purchase_quanlity_propose = 'Số lượng đề nghị' %}</th>
                            <th>{% lang global_product_unit = 'Đơn vị' %}</th>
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
<div class="col-md-5">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang purchase_propose_list = 'Danh sách đề xuất' %}</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            {% include 'Purchase/propose_list.tpl' %}
        </div>
        <!-- /.box-body -->
    </div>
    <!-- /.box -->
</div>

{% endblock %}
{% block custom_js %}
{% include 'partials/date.picker.tpl' %}
{% include 'Purchase/form.js.tpl' %}

<script id="templateAddProductPropose" type="text/x-handlebars-template">
<tr class="class_{ID}" data-id="{ID}">
    <td>{TITLE}<div style="display: none"><input type="hidden" name="product[]"  value="{ID}"></div></td>
    <td><input type="text" class="form-control vsnumber" name="price{ID}" readonly="" value="{PRICE}"></td>
    <td><input type="text" class="form-control vsnumber valid" data-v-min="0" data-v-max="1000000000000" size="6" name="quantity_require{ID}" value="{QUANTITY}" readonly=""></td>
    <td class="form-control vsnumber"><input type="text" class="form-control vsnumber valid" data-v-min="0" data-v-max="1000000000000" size="6" name="quantity{ID}" value=""></td>
    <td>{DVT}</td>
</tr>
</script>

<script type="text/javascript">
    $('#stores_id').on('change',function(){
        blockPage();
        var store = $(this).val();
        var datetime = $("#date").val();

        var url = '{{ MODULE_URL }}getListPurchasePropose';
        $.get(url,{ store: store, date:datetime })
        .done(function(data) {
            jsonData = JSON.parse(data);
            $('#table_add_product tbody').html('');
            for (var i = 0; i < jsonData.length; i++) {
                var str = $('#templateAddProductPropose').html();
                str = str.replace(/{ID}/g,jsonData[i].id);
                str = str.replace(/{TITLE}/g,jsonData[i].title);
                str = str.replace(/{PRICE}/g,jsonData[i].price);
                str = str.replace(/{DVT}/g,jsonData[i].dvt);
                str = str.replace(/{QUANTITY}/g,jsonData[i].quanity_require);
                $('#table_add_product tbody').append(str);
            }
            $('#table_add_product tbody').find('.vsnumber').autoNumeric('init');
        })
        .fail(function( jqXHR, textStatus ) {
            notie.alert(3, "Request failed: " + textStatus,3 );
        });
        unBlockPage();
    })

    $("#date").change(function(){
            $("#stores_id").trigger("change");
        })

    $('.detail_purchasePropose').on('click',function(){
            var store = $(this).attr("data-id");
            var date = $(this).attr("data-type");
            var url = '{{ MODULE_URL }}proposeDetail';;
            $.ajax({
                url: url,
                type: 'GET',
                data: {store:store,date:date},
                dataType:'html',
                success:function(data){
                    $('.modal-body').html(data);
                    $('#myModal').modal('show');
                }
            });
        })
</script>
{% endblock custom_js %}
