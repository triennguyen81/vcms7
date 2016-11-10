<script type="text/javascript">
// Remove an item in option
$('#{{ productContainerId }}').on('click','.remove-product',function(){
    var $productItem = $(this).parents('.product-item');
    $productItem.remove();
});
</script>
