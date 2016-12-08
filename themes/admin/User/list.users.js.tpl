<script type="text/javascript">
// Add products process
$('#add-users').click(function(){
    var $itemIds = $('#{{ userContainerId }}').find('input[name="ignore_user_ids[]"]');
    if($itemIds.length > 0) {
        $(this).data('params','&'+$itemIds.serialize());
    }
});
</script>
