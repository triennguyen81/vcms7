<div class="form-group">
    <label for="file_title">{% lang global_title = 'Tiêu đề' %} <small class="label bg-red">{{ LANG.t('global_required', 'Bắt buộc') }}</small></label>
    <input type="text" class="form-control" id="file_title" value="" />
</div>
<div class="form-group">
    <label for="file_title">{% lang global_description = 'Mô tả' %}</label>
    <input type="text" class="form-control" id="file_title" value="" />
</div>
<div class="form-group">
    <label for="file_title">{% lang global_url = 'Liên kết URL' %}</label>
    <input type="text" class="form-control" id="file_title" value="" />
</div>
	<input id="folder_name" type="text" name="folder_name" class="form-control" autofocus="autofocus" />
	<span class="input-group-btn">
		<button id="btn_save_folder" class="btn btn-primary
		" type="submit" title="{{ LANG.t('global_save', 'Lưu') }}">{{ LANG.t('global_save', 'Lưu') }}</button>
	</span>
</div>

<script type="text/javascript">
$(document).ready(function() {
	$('#folder_name').focus();

	$('#btn_save_folder').click(function(event) {
		var folder_name = $('#folder_name');
		var name = folder_name.val();

        if (folder_name.val() == '') {
			alert('{{ LANG.t(REQUEST.vs(0) ~ "_folder_name_required", "Tên thư mục không được để trống") }}');
			folder_name.focus();
			return false;
		}

        var request = $.ajax({
            url: "{{ MODULE_URL }}folder",
            method: "POST",
            data: {
            	name : name,
            	id : {{ cateParentId }}
            }
        });

        request.done(function(msg) {
            notie.alert(1, msg, 3);
            location.reload();
        });

        request.fail(function( jqXHR, textStatus ) {
            notie.alert(3, "Request failed: " + textStatus, 3);
            location.reload();
        });
	});
});
</script>