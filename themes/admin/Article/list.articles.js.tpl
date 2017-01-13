<script type="text/javascript">
// Add articles process
$('.add-articles').click(function(){
    var $itemIds = $('#{{ articleContainerId }}').find('input[name="ignore_article_ids[]"]');
    if($itemIds.length > 0) {
        $(this).data('params','&'+$itemIds.serialize());
    }
});
</script>
