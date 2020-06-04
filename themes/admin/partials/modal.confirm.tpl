<div id="modal-confirm" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title text-blue"><i class="icon fa fa-exclamation-circle"></i> <span id="cf-title"></span>: <b id="cf-name"></b></h4>
      </div>
      <div class="modal-body">
          <div class="alert alert-warning alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h4><i class="icon fa fa-warning"></i> <span id="cf-message"></span></h4>
                <p id="cf-help"></p>
          </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">{% lang global_no = 'Không' %}</button>
        <a id="btn-confirm" href="" role="button" class="btn btn-primary">{% lang global_yes = 'Có' %}</a>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<script>
$('#modal-confirm').on('show.bs.modal', function (e) {
    var $modal = $(this);
    var $button = $(e.relatedTarget); // Button that triggered the modal
    
    // Getting main title data
    var $title = $button.data('title');
    if($vsSystem.isDefined($title)) $('#cf-title').html($title);
    else $('#cf-title').html('{% lang global_delete_confirm = 'Xác nhận xoá' %}');
    
    // The title of confirming object
    var $name = $button.data('name');
    $(this).find('#cf-name').text($name);

    // The main message to warning user
    var $message = $button.data('message');
    if($vsSystem.isDefined($message)) $('#cf-message').html($message);
    else $('#cf-message').html('{% lang global_delete_confirm_message = 'Bạn có chắc muốn xoá đối tượng này' %}?');

    // Help or additional info to user
    var $help = $button.data('help');
    $(this).find('#cf-help').html($help);

    // URL to the action after confirm
    var $url = $button.data('url');
    // Callback after confirm
    var $callback = $button.data('callback');
    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
    if ($vsSystem.isDefined($callback)) {
        $('#btn-confirm').click(function(e){
            e.preventDefault();

            var $buttonData = $button.data();
            $buttonData.object = $button;
            $vsSystem.call($callback, $buttonData);
            $modal.modal('hide');
        });
    }
    else if($vsSystem.isDefined($url)) {
        $url += '{{ (REQUEST.get('page')?'&page='~REQUEST.get('page'))|raw }}'+'{{ (REQUEST.vs(1)!='index'?'&back='~REQUEST.vs)|raw }}';
        $(this).find('#btn-confirm').attr('href', $url)
    }
    else {
        console.log('Whether data.url or data.callback is not defined');
    }
})
</script>
