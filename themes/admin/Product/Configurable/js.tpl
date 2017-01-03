<script type="text/javascript">
$('#btn-create-configurable').click(function(){
    var $valid = true;
    if($('#product-title').val()=='') {
        $valid = false;
    }

    if($('#product-sku').val()=='') {
        $valid = false;
    }

    if($valid === false) {
        $('#tab-product-info').tab('show');
        $('#product-title').valid();
        $('#product-sku').valid();
        return false;
    }

    var $params = '';
    $params += '&title='+$('#product-title').val()+'&sku='+$('#product-sku').val();

    if($('.configurable-product-ids').length > 0) {
        $params += '&'+$('.configurable-product-ids').serialize();
    }

    if($('.configurable-attribute').length > 0) {
        $params += '&'+$('.configurable-attribute').serialize();
    }
    
    $(this).data('params',$params);
});
$('body').on('click','.btn-unplug',function(){
    $(this).parents('tr').remove();
});
$('body').on('click','.btn-remove',function(){
    var $url = '{{ MODULE_URL }}configurable/remove';
    var $row = $(this).parents('tr');
    $.post($url,{ id: $(this).data('id') })
    .done(function(data) {
        if(data.status==true) {
            $row.remove();
        }
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});
</script>
