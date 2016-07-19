<div id="modal-reset" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">{% lang global_structure_reset = "Thiết lập lại cấu trúc" %}</h4>
      </div>
      <div class="modal-body">
        <p>{% lang global_structure_reset_content = "Tác vụ này sẽ thiết lập lại cấu trúc cây với các thành phần trở thành ngang hàng. Bạn có chắc muốn thực hiện tác vụ này" %}?</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">{{ LANG.t('global_confirm_no',"Không") }}</button>
        <a id="a-confirm" href="" role="button" class="btn btn-primary">{{ LANG.t('global_confirm_yes',"Có") }}</a>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<script type="text/javascript">
$('#modal-reset').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget) // Button that triggered the modal
    var objurl = button.data('objurl')
    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
    var modal = $(this)
    modal.find('#a-confirm').attr('href',objurl)
})
</script>
