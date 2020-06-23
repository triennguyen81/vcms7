/**
 * Increase and decreasing button for an input
 */

 $('.btn-decrease').click(function() {
	var $number = parseInt($($(this).data('target')).val()) - 1;
	if($number < 1) $number = 1;
	$($(this).data('target')).val($number);
});

$('.btn-increase').click(function() {
	var $number = parseInt($($(this).data('target')).val()) + 1;
	if($number < 1) $number = 1;
	$($(this).data('target')).val($number);
});
