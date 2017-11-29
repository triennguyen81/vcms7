<script type="text/javascript">
$('#frm-attend').submit(function(e) {
    e.preventDefault();

    if($vsSystem.isDefined($('#note').val())) {
        if($('#note').val().length < 1) {
            $vsAdmin.showError('Bạn chưa nhập vào lý do');
            return;
        }

        if($('#note').val().length < 5) {
            $vsAdmin.showError('Lý do của bạn quá ngắn');
            return;
        }
    }

    $("#btn-checking").prop('disabled', true);

    var $url = $(this).attr('action');
    $vsAdmin.post($url, {
        data: $(this).serialize(),
        success: function($response) {
            $('#attend-panel').html($response.html);
            setTimeout(reloadPanel, 5000);
        },
        fail: function() {}
    });
});

var reloadPanel = function() {
    $url = '{{ MODULE_URL }}panel';
    $vsAdmin.get($url,{
        success:function($response) {
            $('#attend-panel').html($response.html);
        },
        fail: function($response) {

        }
    });
}
</script>
