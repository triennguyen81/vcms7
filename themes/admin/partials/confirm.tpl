<div id="modal-confirm" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title text-blue"><i class="icon fa fa-exclamation-circle"></i> {% lang global_delete_confirm = "Xác nhận xoá" %}: <b id="h4-name"></b></h4>
      </div>
      <div class="modal-body">
        <b>{% lang global_delete_confirm_message = "Bạn có chắc muốn xoá đối tượng này" %}?</b>
        <p id="help-message" class="help-block"></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">{% lang global_no = "Không" %}</button>
        <a id="btn-confirm" href="" role="button" class="btn btn-primary">{% lang global_yes = "Có" %}</a>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<script type="text/javascript">
$('#modal-confirm').on('show.bs.modal', function (e) {
    var $button = $(e.relatedTarget); // Button that triggered the modal
    var $title = $button.data('title');
    var $url = $button.data('url');
    var $message = $button.data('message');
    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
    $(this).find('#h4-name').text($title);
    $(this).find('#help-message').html($message);
    $url += '{{ (REQUEST.get('page')?'&page='~REQUEST.get('page'))|raw }}'+'{{ (REQUEST.vs(1)!='index'?'&back='~REQUEST.vs())|raw }}';
    $(this).find('#btn-confirm').attr('href', $url)
})
</script>
