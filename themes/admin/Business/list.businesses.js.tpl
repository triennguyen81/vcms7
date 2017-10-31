<script type="text/javascript">
$(document).ready(function(){
	// Add businesses process
	$('.add-businesses').click(function(){
	    var $itemIds = $('#{{ businessContainerId }}').find('input[name="ignore_business_ids[]"]');
	    if($itemIds.length > 0) {
	        $(this).data('params','&'+$itemIds.serialize());
	    }
	});
});

$('#business-list').on('click','.remove-business',function(){
    var $businessItem = $(this).parents('.business-item');

    {% if items|length > 0 %}
    	$vsAdmin.post('{{ BASE_URL }}business/deleterelated', {
            data: {
                business_id: $(this).data('id'),
                object_type: '{{ REQUEST.vs(0) }}',
                object_id: {{ objectId }}
            },
            success: function($response) {
                $businessItem.remove();
            },
            fail: function($response) {
                $vsAdmin.showError($response.message);
            }
        });
    {% else %}
    	$businessItem.remove();
    {% endif %}
});
</script>
