<script type="text/javascript">
$(document).ready(function(){
	// Add articles process
	$('.add-articles').click(function(){
	    var $itemIds = $('#{{ articleContainerId }}').find('input[name="ignore_article_ids[]"]');
	    if($itemIds.length > 0) {
	        $(this).data('params','&'+$itemIds.serialize());
	    }
	});
});

$('#article-list').on('click','.remove-article',function(){
    var $articleItem = $(this).parents('.article-item');
	var $objectId = $(this).data('object-id');

	if($objectId > 0) {
		$vsAdmin.post('{{ BASE_URL }}article/deleterelated', {
            data: {
                article_id: $(this).data('id'),
                object_type: '{{ REQUEST.vs(0) }}',
                object_id: $objectId
            },
            success: function($response) {
                if($response.status == true) $articleItem.remove();
            },
            fail: function($response) {
                $vsAdmin.showError($response.message);
            }
        });
	}
	else {
		$articleItem.remove();
	}
});
</script>
