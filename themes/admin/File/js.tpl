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

	$('.file_representative').change(function() {
		blockPage();

        var dataId = $(this).val();

        var request = $.ajax({
            url: "{{ MODULE_URL }}ChangeRepresentative/{{ dataUrl }}",
            method: "POST",
            data: { dataId : dataId }
        });

        request.done(function(data) {
        	var msg = '';

        	if (data == 'true') {
        		msg = '{{ LANG.t(REQUEST.vs(0) ~ '_data_change_representative_sucess', 'Thay đổi file đại diện thành công') }}';
        		notie.alert(1, msg, 3);
        	} else {
        		notie.alert(3,data,3);
        	}
        });

        request.fail(function( jqXHR, textStatus ) {
            notie.alert(3, "Request failed: " + textStatus, 3);
        });

        unBlockPage();

		$('.tr_representative').removeClass('tr_representative');
		$(this).parent().parent().addClass('tr_representative');
	});

	{% if CALL_FROM_URL == 'rte' %}
		$('.apply_img').click(function(){
	        var img_url = $(this).attr('data-img-url');
	        var dialogArguments = top.tinymce.activeEditor.windowManager.getParams();

	        dialogArguments.window.$('#' + dialogArguments.input).val(img_url);

	        top.tinymce.activeEditor.windowManager.close();
	    });
	{% endif %}

	{% if CALL_FROM_URL == 'form' %}
	    $('#btn_select_file').click(function(){
	    	var listFileIds = document.getElementsByName('chkId[]');
	    	var listFileChecked = [];

	    	for (i = 0; i < listFileIds.length; i++) {
		        if (listFileIds[i].type == "checkbox" && listFileIds[i].checked) {
		            listFileChecked.push(listFileIds[i]);
		        }
		    }

	        parent.showListFiles(listFileChecked);
	    });
	{% endif %}
});
</script>