<table id="treetable" class="table table-responsive table-hover table-striped">
    <tr>
        <th>ID</th>
        <th>{% lang reporteveryday_store = 'Tên cửa hàng' %}</th>
        <th>{% lang reporteveryday_date_input = 'Ngày nhập' %}</th>
        <th>{% lang reporteveryday_quantity_require = 'Số lượng yêu cầu' %}</th>
        <th>{% lang rreporteveryday_quantity_sell = 'Số lượng bán ra' %}</th>
        <th>{% lang reporteveryday_money = 'Số tiền thu về' %}</th>
        <th>Xóa</th>
    </tr>
    {% for key, row in report %}
    <tr>
        <td>{{ row.getId }}</td>
        <td>{{list_store[row.getStoresId].getName}}</td>
        <td>{{ row.getReportAt|date('d/m/Y H:i') }}</td>
        <td align="right" style="width:200px;padding-right: 80px" class="vsnumber">{{ row.getQuantityRequire }}</td>
        <td align="right" style="width:150px;padding-right: 80px" class="vsnumber">{{ row.getQuantity }}</td>
        <td align="right" style="width:150px;padding-right: 80px" class="vsnumber">{{ row.getMoney }}</td>
        <td align="center"><a title="{% lang promotion_btn_delete_hint = "Xoá bài này" %}" data-objact="delete" data-objname="{{ row.getTitle }}" data-objid="{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
    </tr>
    {% endfor %} 
    <tr><td colspan="6" style="background-color: white"></td></tr>   
</table>
<div class="col-md-12">{% include "partials/paging.tpl" %}</div> 