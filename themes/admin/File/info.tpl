<div class="form-group">
    <label for="file_title">{% lang global_title = 'Tiêu đề' %}</label>
    <input type="text" class="form-control" id="file_title" value="{{ LANG.t(REQUEST.vs(0) ~ '_info_title_' ~ fileId) }}" />
</div>
<div class="form-group">
    <label for="file_desc">{% lang global_description = 'Mô tả' %}</label>
    <input type="text" class="form-control" id="file_desc" value="{{ LANG.t(REQUEST.vs(0) ~ '_info_desc_' ~ fileId) }}" />
</div>
<div class="form-group">
    <label for="file_alt">{% lang global_alt = 'Nội dung thay thế' %}</label>
    <input type="text" class="form-control" id="file_alt" value="{{ LANG.t(REQUEST.vs(0) ~ '_info_alt_' ~ fileId) }}" />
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
		var title = $('#file_title').val();
        var alt = $('#file_alt').val();
        var desc = $('#file_desc').val();
        var url = $('#file_url').val();

        var request = $.ajax({
            url: "{{ MODULE_URL }}Info",
            method: "POST",
            data: {
            	title : title,
                desc : desc,
                alt : alt,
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