<script type="text/javascript">
// Remove an item in option
$('#{{ productContainerId }}').on('click','.remove-product',function(){
    var $removable = true;
    var $productItem = $(this).parents('.product-item');
    // If item is not new one, make ajax delete
    // if($(this).data('id') > 0) {
    //     var url = '{{ MODULE_URL }}deleterelated/{{ product.getId }}';
    //     $.get(url, { itemid: $(this).data('id') })
    //     .done(function(data){
    //         if(data.result != true) {
    //             notie.alert(3, data.message, 3);
    //         }
    //         else productItem.remove();
    //     })
    //     .fail(function( jqXHR, textStatus ) {console.log('fail');
    //         notie.alert(3, "Request failed: " + textStatus,3 );
    //     });
    // }
    //else 
    $productItem.remove();
});
</script>
