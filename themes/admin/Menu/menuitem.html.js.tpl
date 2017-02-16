<script type="text/javascript">
// Menu content double click action
$('body').on('dblclick','.menu-content',function() {
    editItem($(this));
});
// Menu edit button click
$('body').on('click','.btn-edit-menu',function() {
    editItem($(this));
});
// Get edit item form
function editItem($obj) {
    var $url = "{{ MODULE_URL }}edititem";
    var $id = $obj.data('id');
    $.get($url,{ item_id: $id },function(result) {
        if(result.status == true) $('#menu-content-'+$id).html(result.html);
        else notie.alert(3, result.message, 3);
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
}
// Click event for save menu title button
$('body').on('click','.btn-save-menu-title', function() {
    var $id = $(this).data('id');
    var $title = $('#input-'+$id).val();
    var $url = "{{ MODULE_URL }}edititem";
    $.post( $url, { id: $id, title: $title }, function(result) {
        if(result.status == true) {
            $('#menu-content-'+$id).html(result.html);
            notie.alert(1,result.message,3);
        }
        else {
            notie.alert(3,result.message,3);
        }
    }).fail(function(jqXHR, textStatus) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});
$('body').on('click','.btn-cancel-menu-title', function() {
    var $id = $(this).data('id');
    var $url = "{{ MODULE_URL }}menuitem";
    $.get($url,{ item_id: $id },function(result) {
        if(result.status == true) $('#menu-content-'+$id).html(result.html);
        else notie.alert(3, result.message, 3);
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});

$('.target').click(function() {
    var url = "{{ MODULE_URL }}target";
    var id = $(this).attr('data-id');
    var type = $(this).attr('data-type');
    var aid = $(this).attr('id');
    $.post( url, { item_id: id, type: type }, function(data) {
        if (data['error_msg'] == '') {
            $('i.i'+id).removeClass('text-green').addClass('text-white');
            $('#i'+aid).addClass('text-green');
            notie.alert(1, data['success_msg'], 3);
        } else {
            notie.alert(3, data['error_msg'], 3);
        }
    }).fail(function(jqXHR, textStatus) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});
</script>
