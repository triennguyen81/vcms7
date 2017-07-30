<script type="text/javascript">
$('body').on('dblclick', '.category-content', function() {
    editItem($(this));
});
$('body').on('click', '.btn-edit', function() {
    editItem($(this));
});
// Get edit item form
function editItem($obj) {
    var $url = "{{ MODULE_URL }}edititem";
    var $id = $obj.data('id');
    $.get($url, { category_id: $id }, function(data) {
        if(data.status == true)
            $('#category-content-'+$id).html(data.html);
        else notie.alert(3, data.message, 3 );
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus, 3);
    });
}

$('body').on('click','.btn-save', function() {
    var $id = $(this).data('id');
    var $value = $('#input-'+$id).val();
    var $url = "{{ MODULE_URL }}edititem";
    $.post( $url, { item_id: $id, item_title: $value, module: '{{ module }}' }, function(data) {
        if(data.status == false) {
            notie.alert(3, data.message,3);
        }
        else {
            $('#category-content-'+$id).html(data.html);
            notie.alert(1, data.message,3);
        }
    }).fail(function(jqXHR, textStatus) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});
$('body').on('click','.btn-cancel', function() {
    var $id = $(this).data('id');
    var $url = "{{ MODULE_URL }}categoryitem";
    $.get($url,{ item_id: $id, module: '{{ module }}' },function(data) {
        if(data.status == false) {
            notie.alert(3, data.message, 3);
        } else $('#category-content-'+$id).html(data.html);
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});
</script>
