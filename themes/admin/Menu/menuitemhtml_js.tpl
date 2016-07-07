<script type="text/javascript">
$('.btn-edit').click(function() {
    editItem($(this));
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
