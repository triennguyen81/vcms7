<script src="{{ VENDOR_THEME_URL }}jquery-number/jquery.number.min.js"></script>
<script type="text/javascript">
// Trigger select files to uploads
$('#file-upload').change(function(){
	var $input = document.getElementById("file-upload");
	var $list = $("#file-upload-container tbody");

	// Reset list
	$list.html('');

	$.each($input.files, function($index, $file) {
		var $row = $('<tr data-id="'+$index+'" />');
		$row.append('<td align="right">'+($index+1)+'</td>');
		$row.append('<td><input tabindex='+($index+1)+' type="text" name="name[]" value="'+$file.name+'" class="form-control" /></td>');
		$row.append('<td>'+$file.type+'</td>');
		$row.append('<td align="right">'+convertFileSize($file.size)+'</td>');
		$row.append('<td><a href="#" class="btn-file-upload-delete"><i class="text-red fa fa-2x fa-close"></i></a></td>');
		$list.append($row);
	});

	if($input.files.length > 0) {
		$('#file-upload-container').show();
	} else $('#file-upload-container').hide();
});

$('#file-upload-container').on('click', '.btn-file-upload-delete', function(){
	var $list = $("#file-upload-container tbody");
	var $row = $(this).parents('tr');
	$list.append('<input type="hidden" name="ignore_keys[]" value="'+$row.data('id')+'" />');
	$row.remove();

	if($list.find('tr').length < 1) {
		$('#file-upload-container').hide();
	}
});

var convertFileSize = function($size) {
	var $count = 0;
	while($size > 1000) {
		$size = $size/1000;
		$count++;
	}

	var $suffix = 'B';
	switch($count) {
		case 1: $suffix = 'KB'; break;
		case 2: $suffix = 'MB'; break;
		case 3: $suffix = 'GB'; break;
		case 4: $suffix = 'TB'; break;
	}

	return Math.round($size) + ' ' + $suffix;
}

$('#btn-file-start-upload').click(function(){
	$('#frm-file-upload').submit();
});
</script>
