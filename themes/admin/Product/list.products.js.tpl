<script type="text/javascript">
// Add products process
$('#add-products').click(function(){
    var $itemIds = $('#{{ productContainerId }}').find('input[name="ignore_product_ids[]"]');
    if($itemIds.length > 0) {
        $(this).data('params','&'+$itemIds.serialize());
    }
});
</script>
