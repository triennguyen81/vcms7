<script type="text/javascript">
$('.btn-save').click(function() {
    var id = $(this).attr('data-id');
    var value = $('#input-'+id).val();
    var url = "{{ MODULE_URL }}edititem";
    $.post( url, { item_id: id, item_title: value }, function(data) {
        if(data == 'false') {
            var msg = "{% lang noedit menu_title_save_error = 'Quá trình lưu bị lỗi, vui lòng thử lại!' %}";
            notie.alert(3,msg,3);
        }
        else {
            $('#menu-content-'+id).html(data);
            var msg = "{% lang noedit menu_title_save = 'Tiêu đề đã được lưu' %}";
            notie.alert(1,msg,3);
        }
    }).fail(function(jqXHR, textStatus) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});
$('.btn-cancel').click(function() {
    var id = $(this).attr('data-id');
    var url = "{{ MODULE_URL }}menuitem";
    $.get(url,{ item_id: id },function(data) {
        $('#menu-content-'+id).html(data);
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});
</script>
