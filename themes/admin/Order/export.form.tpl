<form id="frm-export" action="{{ MODULE_URL }}export" method="post">
<div id="modal-export" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">{% lang order_export_header = 'Xuất dữ liệu đơn hàng' %}</h4>
      </div>
      <div class="modal-body">
        <p>{% lang order_export_desc = 'Bạn đang sử dụng chức năng xuất dữ liệu sản phẩm thông qua file Excel. Vui lòng chọn thời gian đặt hàng dưới đây:' %}</p>
        <div class="row picker-container">
            <div class="col-md-6 form-group">
                <label>{% lang order_export_from = 'Ngày bắt đầu' %}</label>
                <div class="input-group">
                    <div class="input-group-addon">
                        <i class="fa fa-calendar"></i>
                    </div>
                    <input name="export_from" class="form-control daterange-picker" placeholder="{% lang global_date_format = 'dd/mm/yyyy' %}" />
                </div>
            </div>
            <div class="col-md-6 form-group">
                <label>{% lang order_export_to = 'Ngày kết thúc' %}</label>
                <div class="input-group">
                    <div class="input-group-addon">
                        <i class="fa fa-calendar"></i>
                    </div>
                    <input name="export_to" class="form-control daterange-picker" placeholder="{% lang global_date_format = 'dd/mm/yyyy' %}" />
                </div>
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">{% lang global_btn_cancel = 'Bỏ qua' %}</button>
        <button type="submit" class="btn btn-primary">{% lang order_export_btn = 'Xuất dữ liệu' %}</a>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
</form>
{% include 'partials/daterange.picker.tpl' %}
