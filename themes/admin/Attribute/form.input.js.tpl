<script type="text/javascript">
$('#select-attribute-group').change(function() {
    blockPage();

    var url = '{{ BASE_URL }}{{ BASE_ADMIN }}?vs=attribute/selectgroup/{{ MODULE_NAME|lower }}';
    var group = $(this).val();

    $.get(url,{ groupId: group })
    .done(function(data) {
        $("#list-attributes").html(data);
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
    unBlockPage();
});
</script>
