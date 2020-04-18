<script>
$('#btn-manual').click(function() {
    // Buld URL parameters
    var $params = '';
    // Get current configurable products' id to ignore in the list
    {# if($('.configurable-product-ids').length > 0) $params += '&'+$('.configurable-product-ids').serialize(); #}
    {# if($('.configurable-attribute-item-ids').length > 0) $params += '&'+$('.configurable-attribute-item-ids').serialize(); #}
    // Get current configurable attributes
    if($('.configuration-attribute').length > 0) $params += '&'+$('.configuration-attribute').serialize();
    {# if($('#configurable-attribute-group').length > 0) $params += '&'+$('#configurable-attribute-group').serialize();
    else {
        notie.alert(3, 'Không xác định được <b>Nhóm thuộc tính</b> để thểm sản phẩm đã có vào cấu hình', 3);
        return;
    } #}

    $(this).data('params',$params);
});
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
    $configurableProductRow = $(this).parents('tr');

    if($(this).data('id') > 0) {
        $('#configurable-products').append(
            '<input type="hidden" name="configuration[remove_products][]" value="' + $configurableProductRow.data('id') + '">'
        );
    }

    $configurableProductRow.remove();
});

$('body').on('click','.btn-remove',function(){
    var $row = $(this).parents('tr');

    $vsAdmin.post('{{ MODULE_URL }}configuration/remove', {
        data: { id: $(this).data('id') },
        success: function($response) {
            $row.remove();
        },
        fail: function($response) {
            notie.alert(3, $response.message, 3);
        }
    });
});
</script>
