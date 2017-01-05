<script type="text/javascript">
$('body').on('click','.category-expand', function(){
    var $id = $(this).data('id');
    var $level = $(this).data('level');
    var $url = "{{ BASE_URL }}{{ BASE_ADMIN }}?vs=category/children";
    $.get($url, {id: $id, level: $level })
    .done(function(data){
        if(data.status == true) {
            $('#category-'+$id).append(data.html);
        }
        else {
            notie.alert(3, data.message, 3);
        }
    })
    .fail(function(jqXHR, textStatus) {
        notie.alert(3, "Request failed: " + textStatus, 3);
    });
});
</script>
