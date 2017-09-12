<script type="text/javascript">
$('.is-default').on('ifChecked ifUnchecked',function(e){
    if(e.type == 'ifChecked') {
        var $url = '{{ MODULE_URL }}setdefault';

        $vsAdmin.post($url, {
            data: {
                currency_id: $(this).val()
            },
            success: function($response) {

            },
            fail: function($response) {
                $('#ajax-error').show('slow');
                $('#ajax-error-msg').text($response.message);
            }
        });
    }
});
</script>
