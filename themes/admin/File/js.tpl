<script type="text/javascript">
$(document).ready(function(){
	$('#files_to_upload').change(function(){
		var input = document.getElementById("files_to_upload");
		var ul = document.getElementById("list_file_input");

		while (ul.hasChildNodes()) {
			ul.removeChild(ul.firstChild);
		}

		for (var i = 0; i < input.files.length; i++) {
			var li = document.createElement("li");
			li.setAttribute('class', 'list-group-item');
			li.innerHTML = input.files[i].name;
			ul.appendChild(li);
		}

		if(ul.hasChildNodes()) {
			$('#start_upload').show();
		}
	});

	$('#start_upload').click(function(){
		$('#form_upload_files').submit();
	});

	{% if RTE_URL %}
		$('.apply_img').click(function(){
	        var img_url = $(this).attr('data-img-url');
	        var dialogArguments = top.tinymce.activeEditor.windowManager.getParams();

	        dialogArguments.window.$('#' + dialogArguments.input).val(img_url);

	        top.tinymce.activeEditor.windowManager.close();
	    });
	{% endif %}
});
</script>