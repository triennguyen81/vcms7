{% if ADMIN.getId and ADMIN.mode == 'language' %}
<style type="text/css">
#admin-language-mode { position: absolute; top: 40px; right: 5px; background: #20abe2; z-index: 10001; border: 1px solid #ccc; width: 40px; height: 40px; border-radius: 20px; }
#admin-language-mode a { display: block; padding: 10px; }
#admin-language-mode a:visited, #admin-language-mode a:link { color: white; }
#admin-language-mode a:hover { color: black; }
#admin-language-items { position: absolute; top: 40px; right: 50px; background: white; z-index: 10001; border: 1px solid #ccc; }
#admin-language-items .text-green { color: #00a65a; }
#admin-language-items .text-red { color: red; }
#admin-language-items-container { max-height: 600px; overflow: scroll; }
#admin-language-items-footer { background: white; padding: 10px 0px; border-top: 1px solid #ccc; }
</style>
<div id="admin-language-mode">
	<a id="admin-language-mode-icon" href="#"><i class="fa fa-language"></i></a>
</div>
<div id="admin-language-items" style="display: none;">
    <div id="admin-language-items-container" class="col-md-12">
    	<table class="table table-hover table-striped">
    		<thead>
    			<tr>
    				<th>Khoá</th>
    				<th style="width: 350px">Nội dung</th>
    			</tr>
    		</thead>
    		<tbody>
    		{% for key, text in LANG.getPageLanguageItems %}
    			<tr>
    				<td id="{{ key }}">{{ key }}<br /><span class="message"></span></td>
    				<td><textarea data-key="{{ key }}" class="lang-item form-control">{{ text }}</textarea></td>
    			</tr>
    		{% endfor %}
    		</tbody>
    	</table>
    </div>
    <div class="col-md-12">
        <div id="admin-language-items-footer">
            <div class="pull-right">
                <button id="btn-done" type="button" class="btn btn-primary"><i class="fa fa-check"></i> Hoàn tất</button>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
</div>
<script type="text/javascript">
$('#admin-language-mode-icon').click(function(){
    $('#admin-language-items').toggle('slow');
    return false;
});
$('#btn-done').click(function(){
    $('#admin-language-items').hide('slow');
});
$('.lang-item').change(function(){
    var $key = $(this).data('key');
    var $value = $(this).val();
    var $languageId = {{ LANG.getLanguage.getId }};
    var $url = "{{ ROOT_URL }}vsadmin.php?vs=language/savepublicitem";
    $.post($url,{ key: $key, value: $value, language_id: $languageId })
    .done(function(data) {
        if(data.status == true) {
            $('#'+$key+' .message').addClass('text-green');
            $('#'+$key+' .message').removeClass('text-red');
            $('#'+$key+' .message').text('Đã lưu!');
        }
        else {
            $('#'+$key+' .message').addClass('text-red');
            $('#'+$key+' .message').removeClass('text-green');
            $('#'+$key+' .message').text('Thất bại: '+ data.message +'!');
        }
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});
</script>
{% endif %}
