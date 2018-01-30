<form id="frm-client-transfer" name="frm" role="form" action="{{ BASE_URL }}seoservice/transfer" method="post">
<input id="transfer-client-id" type="hidden" name="client_id" value="" />
<div id="modal-client-transfer" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">
                    <i class="fa fa-user text-light-blue"></i>
                    {% lang seoservice_client_transfer = 'Chuyển quyền sở hữu khách hàng' %}: <strong id="transfer-client-name"></strong>
                </h4>
            </div>
            <div class="modal-body">
                <div id="product-modal-error" class="alert alert-danger alert-dismissible" style="display: none;">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <h4><i class="icon fa fa-ban"></i> {% lang global_error_header = 'Có lỗi xảy ra!' %}</h4>
                    <div id="product-modal-error-message"></div>
                </div>
                <div class="box">
                    <div class="box-body">
                        <div class="form-group">
                            <label for="product-title">{% lang seoservice_client_transfer_to = 'Chuyển quyền sở hữu KH đến' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                            <select name="owner_id" data-placeholder="Nhập tên người dùng" style="width: 100%" class="transfer-select-user">
                                <option></option>
                            </select>
                            <p class="help-block">{{ LANG.t(REQUEST.vs(0)~'_title_help', 'Ví dụ: Macbook Pro Retina - Mid 2016') }}.</p>
                        </div>
                    </div>
                    <!-- /.box-body -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="pull-left btn btn-default" data-dismiss="modal"><i class="fa fa-close"></i> {% lang global_btn_cancel = "Bỏ qua" %}</button>
                <button type="submit" class="btn btn-primary"><i class="fa fa-plus"></i> {% lang global_btn_add = "Thêm" %}</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
</form>
<script type="text/javascript">
$('#modal-client-transfer').on('show.bs.modal', function (e) {
    var $modal = $(this);
    var $button = $(e.relatedTarget); // Button that triggered the modal
    $('#transfer-client-id').val($button.data('id'));
    $('#transfer-client-name').text($button.data('name'));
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
