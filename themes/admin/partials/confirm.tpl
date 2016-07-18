<div id="modal-confirm" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">{{ LANG.t('global_delete_confirm',"Xác nhận xoá:")}} <b id="h4-name"></b></h4>
      </div>
      <div class="modal-body">
        <p>{{ LANG.t('global_delete_confirm_msg',"Bạn có chắc muốn xoá đối tượng này") }}?</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">{{ LANG.t('global_confirm_no',"Không") }}</button>
        <a id="a-confirm" href="" role="button" class="btn btn-primary">{{ LANG.t('global_confirm_yes',"Có") }}</a>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<script type="text/javascript">
$('#modal-confirm').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget) // Button that triggered the modal
    var objid = button.data('objid') // Extract info from data-* attributes
    var objname = button.data('objname')
    var objact = button.data('objact')
    var objurl = button.data('objurl')
    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
    var modal = $(this)
    modal.find('#h4-name').text(objname)
    if(objurl == undefined){
        objurl = '{{ MODULE_URL }}' + objact + '/' + objid + '{{ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) | raw }}' + '{{ (REQUEST.vs(1) != 'index' ? '&back=' ~ REQUEST.vs()) | raw }}';
    }
    modal.find('#a-confirm').attr('href',objurl)
})
</script>