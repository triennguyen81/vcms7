<script type="text/javascript">
$(document).ready(function(){
	$('.chkFile, #chkAllFile').iCheck({
        checkboxClass: 'icheckbox_square-blue',
        radioClass: 'iradio_square-blue'
    });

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

	{% if CALL_FROM == 'rte' %}
		$('.apply_img').click(function(){
	        var img_url = $(this).attr('data-img-url');
	        var dialogArguments = top.tinymce.activeEditor.windowManager.getParams();

	        dialogArguments.window.$('#' + dialogArguments.input).val(img_url);

	        top.tinymce.activeEditor.windowManager.close();
	    });

	    $('#btn_select_file').click(function(){
	    	var limit = {{ FILE_DATA_LIMIT > 1 ? FILE_DATA_LIMIT : 1 }};
	    	var img_url = $('input[name="chkId[]"]:checked').data('img-url');
	    	var dialogArguments = top.tinymce.activeEditor.windowManager.getParams();

	        dialogArguments.window.$('#' + dialogArguments.input).val(img_url);

	        top.tinymce.activeEditor.windowManager.close();
	    });
	{% endif %}

	{% if CALL_FROM == 'form' %}
	    $('#btn_select_file').click(function(){
	    	var limit = {{ FILE_DATA_LIMIT > 1 ? FILE_DATA_LIMIT : 1 }};
	    	var object = '{{ FILE_DATA_OBJECT }}';
	    	var item = '{{ FILE_DATA_ITEM }}';
	    	var setting = '{{ FILE_DATA_SETTING }}';
	    	var type = '{{ FILE_TYPE }}';
	    	var responsive = '{{ FILE_DATA_RESPONSIVE }}';
	    	var listFileIds = document.getElementsByName('chkId[]');
	    	var listFileChecked = [];

	    	if (!listFileIds.length) {
				listFileIds = document.getElementsByName('chkId');
			}

			for (i = 0; i < listFileIds.length; i++) {
		        if ((listFileIds[i].type == "checkbox" || listFileIds[i].type == "radio") && listFileIds[i].checked) {
		            listFileChecked.push(listFileIds[i]);
		        }
		    }
		    if (listFileChecked.length > limit) {
		    	var msg = '{% lang file_data_over_limit = "Số file chọn đã vượt quá giới hạn cho phép" %}';
		    	swal('{% lang global_error = "Lỗi!" %}', msg, 'error');
        		return false;
			}

	        parent.showListFiles(listFileChecked, object, item, setting, type, responsive);
	    });
	{% endif %}

	{% if CALL_FROM == 'banner' %}
	    $('#btn_select_file').click(function(){
	    	var limit = {{ FILE_DATA_LIMIT > 1 ? FILE_DATA_LIMIT : 1 }};
	    	var object = 'banner';
	    	var item = '{{ FILE_DATA_ITEM }}';
	    	var setting = 'banner';
	    	var type = 'image';
	    	var responsive = '{{ FILE_DATA_RESPONSIVE }}';
	    	var listFileIds = document.getElementsByName('chkId[]');
	    	var listFileChecked = [];

	    	if (!listFileIds.length) {
				listFileIds = document.getElementsByName('chkId');
			}

			for (i = 0; i < listFileIds.length; i++) {
		        if ((listFileIds[i].type == "checkbox" || listFileIds[i].type == "radio") && listFileIds[i].checked) {
		            listFileChecked.push(listFileIds[i]);
		        }
		    }

		    if (listFileChecked.length > limit) {
		    	var msg = '{% lang file_data_over_limit = "Số file chọn đã vượt quá giới hạn cho phép" %}';
		    	swal('{% lang global_error = "Lỗi!" %}', msg, 'error');
        		return false;
			}

	        parent.showListFiles(listFileChecked, object, item, setting, type, responsive);
	    });
	{% endif %}

	{% if CALL_FROM == 'setting' %}
	    $('#btn_select_file').click(function(){
	    	var img_url = $('input[name="chkId[]"]:checked').attr('data-img-url');
	    	var setting = '{{ FILE_DATA_SETTING }}';

	        parent.showSettingFiles(setting, img_url);
	    });
	{% endif %}
	
	{% if CALL_FROM == 'avatar' %}
	    $('#btn_select_file').click(function(){
	    	var img_url = $('input[name="chkId[]"]:checked').attr('data-img-url');
	    	var avatar = '{{ FILE_DATA_SETTING }}';
	    	// console.log(img_url);
	        parent.showAvatarFiles(avatar, img_url);
	    });
	{% endif %}

	{% if CALL_FROM == 'attribute' %}
	    $('#btn_select_file').click(function(){
	    	var img_url = $('input[name="chkId"]:checked').attr('data-img-url');
	    	var setting = '{{ FILE_DATA_SETTING }}';

	        parent.showAttributeFiles(setting, img_url);
	    });
	{% endif %}
});
</script>
