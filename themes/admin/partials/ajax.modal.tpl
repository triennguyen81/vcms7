<div id="modal-ajax" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
        <div id="modal-header" class="modal-header" style="display: none;">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title">
            <i class="fa fa-info-circle text-light-blue"></i>
            <span id="ajax-modal-title"></span>
            </h4>
        </div>
      <div class="modal-body" id="modal-body">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">{% lang global_modal_close = 'Đóng' %}</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<script>
$('#modal-ajax').on('show.bs.modal', function (event) {
    var $button = $(event.relatedTarget); // Button that triggered the modal
    var $url = $button.data('url');
    var $paramsString = $button.data('params');
    if(typeof $paramsString !== 'undefined') {
        $url += $paramsString;
    }
    var $type_list = $('input[name=product_list_type]:checked').val();
    if(typeof $type_list !== 'undefined') {
        var $para = '&type_list=';
        $para +=$type_list;
        $url += $para;
    }
    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
    var $modal = $(this);
    var $title = $button.data('title');
    if(typeof $title !== 'undefined') {
        $('#ajax-modal-title').text($title);
        $('#modal-header').show();
    }
    else $('#modal-header').hide();

    $modal.find('#modal-body').html("Loading content...");
    // modal.find('#h4-title').text(title);
    $.get($url)
    .done(function(data) {
        $modal.find("#modal-body").html(data);
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});
</script>
