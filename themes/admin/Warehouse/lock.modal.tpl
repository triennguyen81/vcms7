<div id="modal-warehouse-lock" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title text-blue"><i class="icon fa fa-exclamation-circle"></i> Xác nhận khoá dữ liệu: <b>{% if warehouse.getId %}Kho hàng {{ warehouse.getTitle }}{% else %}Toàn bộ kho hàng{% endif %}</b></h4>
      </div>
      <div class="modal-body">
          <div class="alert alert-warning alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h4><i class="icon fa fa-warning"></i> Bạn có chắc muốn khoá dữ liệu {% if warehouse.getId %}Kho hàng {{ warehouse.getTitle }}{% else %}Toàn bộ kho hàng{% endif %}?</h4>
                <p id="help-message">Hệ thống sẽ khoá dữ liệu hoạt động của kho hàng từ thời điểm hiện tại trở về trước. Toàn bộ tài khoản không có quyền chủ sở hữu cửa hàng sẽ không thể xoá hay điều chỉnh chi tiết các hoạt động ghi nhận từ thời điểm hiện tại trở về trước. Các dữ liệu ghi nhận sau thời điểm hiện tại vẫn có thể thao tác.</p>
          </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">{% lang global_no = "Không" %}</button>
        <a id="btn-confirm" href="" role="button" class="btn btn-primary">{% lang global_yes = "Có" %}</a>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<script type="text/javascript">
$('#modal-warehouse-lock').on('show.bs.modal', function (e) {
    var $modal = $(this);
    var $button = $(e.relatedTarget); // Button that triggered the modal
    // var $confirmTitle = $button.data('confirm-title');
    // var $title = $button.data('title');
    var $url = $button.data('url');
    // var $callback = $button.data('callback');
    // var $message = $button.data('message');
    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
    // $(this).find('#h4-name').text($title);
    // $(this).find('#help-message').html($message);

    // if($vsSystem.isDefined($confirmTitle)) $('#confirm-title').html($confirmTitle);
    // if ($vsSystem.isDefined($callback)) {
    //     $('#btn-confirm').click(function(e){
    //         e.preventDefault();
    //
    //         var $buttonData = $button.data();
    //         $buttonData.object = $button;
    //         $vsSystem.call($callback, $buttonData);
    //         $modal.modal('hide');
    //     });
    // }
    // else if($vsSystem.isDefined($url)) {
        // $url += '{{ (REQUEST.get('page')?'&page='~REQUEST.get('page'))|raw }}'+'{{ (REQUEST.vs(1)!='index'?'&back='~REQUEST.vs())|raw }}';
        $(this).find('#btn-confirm').attr('href', $url)
    // }
    // else {
    //     console.log('Whether data.url or data.callback is not defined');
    // }
})
</script>
