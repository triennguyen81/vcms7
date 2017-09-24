<script type="text/javascript">
$('.btn-cancel').click(function() {
    var id = $(this).attr('data-id');
    var url = "{{ MODULE_URL }}labelitem";
    $.get(url,{ item_id: id },function(data) {
        $('#label-content-'+id).html(data);
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});
</script>
