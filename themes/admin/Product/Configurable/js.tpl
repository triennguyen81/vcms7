<script type="text/javascript">
// Click hanler for creating configurable button
$('#btn-create-configurable').click(function(){
    // Product title & sku must be input before creating configurable
    var $valid = true;
    // Check if title and sku input yet
    if($('#product-title').val()=='') $valid = false;
    if($('#product-sku').val()=='') $valid = false;
    // If one of above not input
    if($valid === false) {
        // Show the info tab
        $('#tab-product-info').tab('show');
        // Fire Jquery validator message
        $('#product-title').valid();
        $('#product-sku').valid();
        return false;
    }
    // Buld URL parameters
    var $params = '';
    $params += '&title='+$('#product-title').val()+'&sku='+$('#product-sku').val();
    // Get current configurable products' id
    if($('.configurable-product-ids').length > 0) $params += '&'+$('.configurable-product-ids').serialize();
    if($('.configurable-attribute-item-ids').length > 0) $params += '&'+$('.configurable-attribute-item-ids').serialize();
    // Get current configurable attributes
    if($('.configurable-attribute').length > 0) $params += '&'+$('.configurable-attribute').serialize();
    if($('#configurable-attribute-group').length > 0) $params += '&'+$('#configurable-attribute-group').serialize();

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
