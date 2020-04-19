<script>
$(document).ready(function(){
	// Add products process
	$('.add-products').click(function(){
	    var $itemIds = $('#{{ productContainerId }}').find('input[name="i_ids[]"]');
	    if($itemIds.length > 0) {
	        $(this).data('params','&'+$itemIds.serialize());
	    }
	});

	initSelectProduct();
});

$('#{{ productContainerId }}').on('click','.remove-product',function(){
    var $productItem = $(this).parents('.product-item');
	var $objectId = $(this).data('object-id');

	if($objectId > 0) {
		$vsAdmin.post('{{ BASE_URL }}product/deleterelated', {
            data: {
                product_id: $(this).data('id'),
                object_type: '{{ REQUEST.vs(0) }}',
                object_id: $objectId
            },
            success: function($response) {
                if($response.status == true) $productItem.remove();
            },
            fail: function($response) {
                $vsAdmin.showError($response.message);
            }
        });
	}
	else {
		$productItem.remove();
	}
});

function initSelectProduct() {
	$('.select input:radio[name="product_id_selected"]')
	.iCheck({
	    radioClass: 'iradio_square-blue'
	})
	.on('ifChecked', function(e){
		$('.product-item .selected').removeClass('selected');
		$(this).parents('.product-item').find('.product-item-border').addClass('selected');
	});
}
</script>
