<script type="text/javascript">
$('#frm-attend').submit(function(e) {
    e.preventDefault();

    var $url = $(this).attr('action');
    $vsAdmin.post($url, {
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
