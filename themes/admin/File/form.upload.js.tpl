<script type="text/javascript">
// Trigger select files to uploads
$('#file-upload').change(function(){
	var $input = document.getElementById("file-upload");
	var $list = $("#list-file-upload");

	// Reset list
	$list.html('');

	for (var i = 0; i < $input.files.length; i++) {
		var $item = $('<li/>');
		$item.addClass('list-group-item');
		$item.html($input.files[i].name);
		$list.append($item);
	}

	if($list.children().length > 0) {
		$('#btn-start-upload').show();
	}
});

$('#btn-start-upload').click(function(){
	$('#frm-upload-file').submit();
});
</script>
