<table id="treetable" class="table table-responsive table-hover table-striped">
    <tr>
        <th>ID</th>
        <th>{% lang fridge_store = 'Tên cửa hàng' %}</th>
        <th>{% lang fridge_date = 'Ngày nhập hàng' %}</th>
        <th style="width: 80px">{% lang global_status = 'Trạng thái' %}</th>
        <th style="width: 60px"><hasperm>{% lang fridge_detail = 'Chi Tiết' %}</hasperm></th>
    </tr>
    {% for key, row in list_order %}
    <tr>
        <td>{{ row.getId }}</td>
        <td>{{list_store[row.getStoresId].getName}} </td>
        <td>{{ row.getCreatedAt|date('d/m/Y H:i') }}</td>
        <td>
            {% if row.getStatus %}
            {% lang fridge_status = 'Nhập hàng' %}
            {% endif %}
        </td>
        <td align="center"><i class="fa fa-eye detail_fridge" data-id="{{ row.getId }}" data-toggle="modal"></i></td>
    </tr>
    {% endfor %}    
</table>


<!-- Modal -->
<div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Chi Tiết Nhập Hàng Tủ Lạnh</h4>
      </div>
      <div class="modal-body"> </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
