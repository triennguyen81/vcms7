<table id="treetable" class="table table-responsive table-hover table-striped">
    <tr>
        <th>{% lang purchase_store = 'Tên cửa hàng' %}</th>
        <th>{% lang purchase_propose_date = 'Ngày đề xuất' %}</th>
        <th>{% lang purchase_propose_total = 'Tổng' %}</th>
        <th style="width: 60px"><hasperm>{% lang purchase_detail = 'Chi Tiết' %}</hasperm></th>
    </tr>
    </tr>
    {% for key, row in purchasePropose %}
    <tr>
        <td>{{list_store[row.getStoresId].getName}} </td>
        <td>{{ row.getDateAt|date('d/m/Y') }}</td>
        <td class="vsnumber">{{ row.getQuantity }}</td>
        <td align="center"><i class="fa fa-eye detail_purchasePropose" data-id="{{row.getStoresId}}" data-type= "{{ row.getDateAt|date('d/m/Y')}}" data-toggle="modal"></i></td>
    </tr>
    {% endfor %}
    <tr><td colspan="5" style="background-color: white"></td></tr>  
</table>
<div class="col-md-12">{% include "partials/paging.tpl" %}</div> 
<!-- Modal -->
<div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">{% lang purchase_propose_detail_title ='Chi Tiết đề xuất thêm hàng' %}</h4>
      </div>
      <div class="modal-body"> </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
