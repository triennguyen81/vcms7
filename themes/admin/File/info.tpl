<div class="form-group">
    <label for="file_title">{% lang global_title = 'Tiêu đề' %} <small class="label bg-red">{{ LANG.t('global_required', 'Bắt buộc') }}</small></label>
    <input type="text" class="form-control" id="file_title" value="{{ LANG.t(REQUEST.vs(0) ~ '_info_title_' ~ fileId) }}" />
</div>
<div class="form-group">
    <label for="file_desc">{% lang global_description = 'Mô tả' %}</label>
    <input type="text" class="form-control" id="file_desc" value="{{ LANG.t(REQUEST.vs(0) ~ '_info_desc_' ~ fileId) }}" />
</div>
<div class="form-group">
    <label for="file_url">{% lang global_url = 'Liên kết URL' %}</label>
    <input type="text" class="form-control" id="file_url" value="{{ LANG.t(REQUEST.vs(0) ~ '_info_url_' ~ fileId) }}" />
</div>
<div class="form-group">
    <button id="btn_save_data" class="btn btn-primary
    " type="submit" title="{{ LANG.t('global_save', 'Lưu') }}">{{ LANG.t('global_save', 'Lưu') }}</button>
</div>

<script type="text/javascript">
$(document).ready(function() {
	$('#file_title').focus();

	$('#btn_save_data').click(function(event) {
		var file_title = $('#file_title');
		var title = file_title.val();
        var file_desc = $('#file_desc');
        var desc = file_desc.val();
        var file_url = $('#file_url');
        var url = file_url.val();

        if (title == '') {
			notie.alert(3, '{{ LANG.t(REQUEST.vs(0) ~ "_info_title", "Tiêu đề file không được để trống") }}', 3);
			file_title.focus();
			return false;
		}

        if (desc == '') {
            notie.alert(3, '{{ LANG.t(REQUEST.vs(0) ~ "_info_desc", "Mô tả file không được để trống") }}', 3);
            return false;
        }

        if (url == '') {
            notie.alert(3, '{{ LANG.t(REQUEST.vs(0) ~ "_info_url", "Liên kết URL file không được để trống") }}', 3);
            return false;
        }

        var request = $.ajax({
            url: "{{ MODULE_URL }}Info",
            method: "POST",
            data: {
            	title : title,
                desc : desc,
                url : url,
                id : {{ fileId }}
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