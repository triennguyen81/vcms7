<script type="text/javascript">
$(document).ready(function(){
    $vsAdmin.selectSearch({
        container: $('#pos-role-select-user'),
        url: '{{ BASE_URL }}admin/suggest',
        ignoreIds: '{{ user.getId }}'
    });
});

$('#pos-role-select-user').change(function(){
    window.location.href = '{{ MODULE_URL }}role/'+$(this).val();
});

$('.pos-role-autosave').change(function(){
    var $url = '{{ MODULE_URL }}role';

    $vsAdmin.post($url, {
        data: {
            user_id: {{ user.getId }},
            group_id: $(this).val(),
            pos_id: $(this).data('id')
        },
        success: function($response) {

        },
        fail: function($response) {
            $('#ajax-error').show('slow');
            $('#ajax-error-msg').text($response.message);
        }
    });
});

$('.btn-reset-role').click(function(){
    var $url = '{{ MODULE_URL }}removerole';
    var $btn = $(this);

    $vsAdmin.post($url, {
        data: {
            pos_id: $(this).data('id'),
            user_id: {{ user.getId }}
        },
        success: function($response) {
            $btn.parents('tr').find('select').val('').trigger('change');
            $('#pos-role-error').hide('slow');
        },
        fail: function($response) {
            $('#ajax-error').show('slow');
            $('#ajax-error-msg').text($response.message);
        }
    });
});
</script>
