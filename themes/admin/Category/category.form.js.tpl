<script type="text/javascript">
$('.btn-save').click(function() {
    var $id = $(this).data('id');
    var $value = $('#input-'+$id).val();
    var $url = "{{ MODULE_URL }}edititem";
    $.post( $url, { item_id: $id, item_title: $value, module: '{{ module }}' }, function(data) {
        if(data.status == false) {
            notie.alert(3, data.message,3);
        }
        else {
            $('#menu-content-'+$id).html(data.html);
            notie.alert(1, data.message,3);
        }
    }).fail(function(jqXHR, textStatus) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});
$('.btn-cancel').click(function() {
    var $id = $(this).data('id');
    var $url = "{{ MODULE_URL }}menuitem";
    $.get($url,{ item_id: $id, module: '{{ module }}' },function(data) {
        if(data.status == false) {
            notie.alert(3, data.message, 3);
        } else $('#menu-content-'+$id).html(data.html);
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});
</script>
