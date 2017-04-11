<div class="row">
    <div class="col-sm-12">
        <label>{% lang global_store_name = 'Cửa Hàng: ' %}</label><span> {{store.getName}}</span>
    </div>
    <div class="col-sm-12">
        <label>{% lang purchase_user_input = 'Người nhập hàng:' %}</label><span> {{userorder.getFirstName}} {{userorder.getLastName}}</span>
    </div>
    <div class="col-sm-12">  
        <label>{% lang global_date ='Ngày:' %}</label><span> {{order_info.getCreatedAt|date('d/m/Y H:i')}}</span>
    </div>
</div>
{% if edit =='editinput' %}
<form id="frmedit" name="frmedit" role="form" action="{{ MODULE_URL }}doedit" method="get">
    <div id='msg' style="text-align: center; color: red"></div>
    <table id="treetable" class="table table-responsive table-hover table-striped">
        <tr>
            <th>{% lang global_stt = '#' %}</th>
            <th>{% lang global_material_name = 'Nguyên liệu' %}</th>
            <th class="title_quanlity">{% lang global_product_quanlity = 'Số lượng' %}</th>
            <th class="title_unit">{% lang global_product_unit = 'Đơn vị' %}</th>
            {% if type != 2 %}
            <th style="text-align: right">{% lang  purchase_detail_price= 'Giá Thành' %}</th>
            <th style="text-align: right">{% lang purchase_detail_total = 'Thành tiền' %}</th>
            <th style="text-align: right">{% lang global_btn_delete = 'Xóa' %}</th>
            {% endif %}
        </tr>
        {% set total = 0 %}
        {% for key, row in order_detail %}
        <tr data-id="{{row.getId}}">
            <td>{{loop.index}}</td>
            <td>{{product[row.getProductId].getTitle}}</td>
            <td align="right">
            <input type="text" class="form-control vsnumber valid" data-v-min="0" data-v-max="1000000000000" size="6" name="{{row.getId}}" value="{{row.getQuantity}}" data-id="4"></td>
            <td align="right">{{product[row.getProductId].attribute('donvi').name()}}</td>
            <td align="right" class="vsnumber">{{row.getPrice}}</td>
            <td align="right" class="vsnumber">{{row.getQuantity * row.getPrice}}</td>
            <td align="center"> <img src="{{ VENDOR_THEME_URL }}delete.png" height="15" width="15" data-id='{{row.getId}}' class="deletePurchaseDetail"></td>
            {% set total = total +  row.getQuantity * row.getPrice %}
        </tr>
        {% endfor %}
        <tr>
            <td colspan="5" style="font-weight: bold;">Tỗng cộng</td>
            <td align="right" class="vsnumber">{{total}}</td>
            <td>&nbsp</td>
        </tr>
    </table>
</form>
{% else %}
<table id="treetable" class="table table-responsive table-hover table-striped">
    <tr>
        <th>{% lang global_stt = '#' %}</th>
        <th>{% lang global_product_name = 'Tên sản phẩm' %}</th>
        <th class="title_quanlity">{% lang global_product_quanlity = 'Số lượng' %}</th>
        <th class="title_unit">{% lang global_product_unit = 'Đơn vị' %}</th>
        {% if type != 2 and type != 5 %}
        <th style="text-align: right">{% lang  purchase_detail_price= 'Giá Thành' %}</th>
        <th style="text-align: right">{% lang purchase_detail_total = 'Thành tiền' %}</th>
        {% endif %}
    </tr>
    {% set total = 0 %}
    {% for key, row in order_detail %}
    <tr>
        <td>{{loop.index}}</td>
        <td>{{product[row.getProductId].getTitle}}</td>
        <td align="right" class="vsnumber">{{row.getQuantity}}</td>
        <td align="right">{{product[row.getProductId].attribute('donvi').name()}}</td>
        {% if type != 2 and type != 5 %}
        <td align="right" class="vsnumber">{{row.getPrice}}</td>
        <td align="right" class="vsnumber">{{row.getQuantity * row.getPrice}}</td>
        {% set total = total +  row.getQuantity * row.getPrice %}
        {% endif %}
    </tr>
    {% endfor %}
    {% if type != 2 and type != 5 %}
    <tr>
        <td colspan="5" style="font-weight: bold;">Tỗng cộng</td>
        <td align="right" class="vsnumber">{{total}}</td>
    </tr>
    {% endif %}
</table>
{% endif %}
<script type="text/javascript">
    $('.vsnumber').autoNumeric('init');

    $('.deletePurchaseDetail').on('click', function(){
        var id = $(this).attr('data-id');
        var url ='{{ MODULE_URL }}detelePurchasesDetail';
        $.ajax({
            url: url,
            type: 'GET',
            data: {id:id},
            dataType:'text',
            success:function(data){
                if(data){
                    if(data =='deleteOne'){
                        $("#msg").html("Delete successfully");
                        $("tr[data-id='" + id +"']").remove();
                    }else if(data =='deleteAll'){
                        window.location.reload();
                    }else{
                        $("#msg").html("Can not delete");
                    }
                    
                }
            }
        });
    })
    $('#saveChange').on('click',function(){
        var url ='{{ MODULE_URL }}doedit';
        $('.vsnumber').each(function(){
            $(this).val($(this).autoNumeric('get'));
        });
        $.ajax({
            url: url,
            type: 'GET',
            data: $('#frmedit').serialize(),
            success:function(data){
                $('#myModal').modal('hide');
            }
        });
    })

</script>