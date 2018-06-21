<form id="frm-client-transfer" name="frm" role="form" action="{{ BASE_URL }}seoservice/masstransfer" method="post">
<div id="modal-client-transfer" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">
                    <i class="fa fa-mail-forward text-light-blue"></i>
                    {% lang seoservice_client_transfer = 'Chuyển quyền sở hữu khách hàng' %}
                </h4>
            </div>
            <div class="modal-body">
                <div id="transfer-modal-error" class="alert alert-danger alert-dismissible" style="display: none;">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <h4><i class="icon fa fa-ban"></i> {% lang global_error_header = 'Có lỗi xảy ra!' %}</h4>
                    <div id="transfer-modal-error-message"></div>
                </div>
                <div class="box box-primary">
                    <div class="box-body">
                        Chức năng này sẽ chuyển quyền sở hữu toàn bộ khách hàng từ một người dùng sang người dùng khác.
                        <div class="form-group">
                            <label>{% lang seoservice_client_transfer_from = 'Người sở hữu hiện tại' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                            <select name="owner_id" data-placeholder="Nhập tên người dùng" style="width: 100%" class="transfer-select-user">
                                <option></option>
                            </select>
                            <p class="help-block">Chọn người sở hữu hiện tại để chuyển toàn bộ khách hàng của người này.</p>
                        </div>
                        <div class="form-group">
                            <label for="product-title">{% lang seoservice_client_transfer_to = 'Chuyển quyền sở hữu KH đến' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                            <select name="receiver_id" data-placeholder="Nhập tên người dùng" style="width: 100%" class="transfer-select-user">
                                <option></option>
                            </select>
                            <p class="help-block">Người sở hữu mới, các khách hàng sau khi chuyển sẽ thuộc người này.</p>
                        </div>
                    </div>
                    <!-- /.box-body -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="pull-left btn btn-default" data-dismiss="modal"><i class="fa fa-close"></i> {% lang global_btn_cancel = "Bỏ qua" %}</button>
                <button type="submit" class="btn btn-primary"><i class="fa fa-mail-forward"></i> Chuyển</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
</form>
<script type="text/javascript">
$('#modal-client-transfer').on('show.bs.modal', function (e) {
    var $modal = $(this);
    var $button = $(e.relatedTarget); // Button that triggered the modal
});
$(document).ready(function(){
    var $userSearchData = {
        container: $('.transfer-select-user'),
        url: '{{ BASE_URL }}admin/suggest',
        language: {
            errorLoading: function() {
                return '{% lang seoservice_client_transfer_user_not_found = 'Không tìm thấy người dùng mà bạn nhập.' %}';
            }
        }
    }
    $vsAdmin.selectSearch($userSearchData);
});
</script>
