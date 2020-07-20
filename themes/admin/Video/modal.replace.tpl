<form id="frm-replace" action="{{ MODULE_URL }}replace" method="post">
<div id="modal-replace" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">{% lang article_replace = 'Thay thế nội dung toàn bộ bài viết' %}</h4>
      </div>
      <div class="modal-body">
          <p>{% lang article_replace_help = 'Tác vụ này sẽ thay thế toàn bộ nội dung bài viết có trên hệ thống. Vui lòng cân nhắc thật kỹ trước khi thao tác.' %}</p>
          <div class="row">
              <div class="col-md-12">
                  <div class="form-group">
                      <label>Nội dung cũ</label>
                      <input class="form-control" type="text" name="from" />
                  </div>
              </div>
              <div class="col-md-12">
                  <div class="form-group">
                      <label>Nội dung mới</label>
                      <input class="form-control" type="text" name="to" />
                  </div>
              </div>
          </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">{% lang global_confirm_no = 'Không' %}</button>
        <button type="submit" class="btn btn-primary">{% lang article_btn_replace = 'Thay thế' %}</a>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
</form>
