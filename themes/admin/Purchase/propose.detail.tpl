<div class="row">
    <div class="col-sm-12">
        <label>{% lang global_store_name = 'Cửa Hàng: ' %}</label><span> {{store.getName}}</span>
    </div>
    <div class="col-sm-12">  
        <label>{% lang global_date ='Ngày:' %}</label><span> {{date}}</span>
    </div>
</div>
<table id="treetable" class="table table-responsive table-hover table-striped">
    <tr>
        <th>{% lang global_stt = '#' %}</th>
        <th>{% lang global_product_name = 'Tên sản phẩm' %}</th>
        <th class="title_unit">{% lang global_product_unit = 'Đơn vị' %}</th>
        <th class="title_quanlity">{% lang global_product_quanlity = 'Số lượng' %}</th>
    </tr>
    {% set total = 0 %}
    {% for key, row in proposeDetail %}
    <tr>
        <td>{{loop.index}}</td>
        <td>{{purchaseProducts[row.getProductId].getTitle}}</td>
        <td align="right">{{purchaseProducts[row.getProductId].attribute('donvi').name()}}</td>
        <td align="right" class="vsnumber">{{row.getQuantity}}</td>
        {% set total = total +  row.getQuantity %}
    </tr>
    {% endfor %}
    <tr>
        <td colspan="3" style="font-weight: bold;">Tỗng cộng</td>
        <td align="right" class="vsnumber">{{total}}</td>
    </tr>
</table>
<script type="text/javascript">
    $('.vsnumber').autoNumeric('init');
</script>