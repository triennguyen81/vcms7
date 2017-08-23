<script type="text/javascript">
$(document).ready(function(){
	// Add products process
	$('#add-products').click(function(){
	    var $itemIds = $('#{{ productContainerId }}').find('input[name="ignore_product_ids[]"]');
	    if($itemIds.length > 0) {
	        $(this).data('params','&'+$itemIds.serialize());
	    }
	});

	initSelectProduct();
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

	initPromotion();
}
</script>
