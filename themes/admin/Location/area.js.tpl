<script type="text/javascript">
$('#province').change(function(){
	appendAreas($(this),$('#district'),'district');

	var $first = $('#ward').children(':first').clone()
	$('#ward').prop('disabled',true);
	$('#ward').html('');
	$('#ward').append($first);
});
$('#district').change(function(){
	appendAreas($(this),$('#ward'),'ward');
});
function appendAreas($select, $child, $type) {
	$child.prop('disabled',false);

	var $url = "{{ BASE_URL }}location/children/"+$select.val();
	$.post($url,{ type: $type}).done(function(data){
		if(data.status === true) {
			var $first = $child.children(':first').clone();
			$child.html('');
			$child.append($first);
			$.each(data.areas, function(id,title){
				var $option = '<option value="'+id+'">'+title+'</option>';
				$child.append($option);
			});
		}
		else {
			console.log(data.message);
		}
	})
	.fail(function( jqXHR, textStatus ) {
		console.log(textStatus);
	});
}
</script>
