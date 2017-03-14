<script type="text/javascript">
// Trigger add product function
$('#product_related').on('click','.add-related-product',function(){
    var itemIds = $('#related-product-items')
    .find('input[name="related_product_ids[]"]');
    if(itemIds.length > 0) {
        $(this).data('params','&'+itemIds.serialize());
    }
});
// Remove an item in option
$('#product_related').on('click','.remove-product',function(){
    var removable = true;
    var productItem = $(this).parents('.product-item');
    // If item is not new one, make ajax delete
    if($(this).data('id') > 0) {
        var url = '{{ MODULE_URL }}deleterelated/{{ product.getId }}';
        $.get(url, { product_id: $(this).data('id'), type: 'Product' })
        .done(function(data){
            if(data.result != true) {
                notie.alert(3, data.message, 3);
            }
            else productItem.remove();
        })
        .fail(function( jqXHR, textStatus ) {console.log('fail');
            notie.alert(3, "Request failed: " + textStatus,3 );
        });
    }
    else productItem.remove();
});
</script>
