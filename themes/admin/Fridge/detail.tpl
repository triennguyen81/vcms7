<div class="row">
    <div class="col-sm-12">
        <label>{% lang global_store_name = 'Cửa Hàng: ' %}</label><span> {{store.getName}}</span>
    </div>
    <div class="col-sm-12">
        <label>{% lang fridge_user_inventory = 'Người kiểm kê: ' %}</label><span> {{userorder.getFirstName}} {{userorder.getLastName}}</span>
    </div>
    <div class="col-sm-12">
        <label>{% lang global_date ='Ngày:' %}</label><span> {{order_info.getCreatedAt|date('d/m/Y H:i')}}</span>
    </div>
</div>
<table id="treetable" class="table table-responsive table-hover table-striped">
    <tr>
        <th>{% lang global_stt = '#' %}</th>
        <th>{% lang global_product_name = 'Tên sản phẩm' %}</th>
        <th class="title_quanlity">{% lang global_product_quanlity = 'Số lượng' %}</th>
        <th class="title_unit">{% lang global_product_unit = 'Đơn vị' %}</th>
    </tr>
    {% set total = 0 %}
    {% for key, row in order_detail %}
    <tr>
        <td>{{loop.index}}</td>
        <td>{{product[row.getProductId].getTitle}}</td>
        <td align="right" class="vsnumber">{{row.getQuantity}}</td>
        <td align="right">{{product[row.getProductId].attribute('donvi').name()}}</td>
    </tr>
    {% endfor %}
</table>
<script type="text/javascript">
    $('.vsnumber').autoNumeric('init');
</script>