<form id="frm-import" action="{{ MODULE_URL }}import" method="post" class="form-horizontal">
<div class="form-group">
    <label class="col-sm-5 control-label">{% lang file_import_create_same_directory = "Tạo cấu trúc folder tương tự" %}</label>
    <div class="col-sm-3">
        <input checked type="radio" name="create_sub_directory" value="1" class="minimal" /> {% lang global_yes = "Có" %}
    </div>
    <div class="col-sm-3">
        <input type="radio" name="create_sub_directory" value="0" class="minimal" /> {% lang global_no= "Không" %}
    </div>
</div>
<div class="form-group">
    <label class="col-sm-5 control-label">{% lang file_import_directory = "Thư mục cần đồng bộ" %}</label>
	<div class="col-sm-7">
        <select id="directory" name="directory" class="vsselect form-control">
            <option value="">{% lang file_import_directory_choose = "Chọn thư mục" %}</option>
            {% for directory in directories %}
            <option value="{{ directory.path }}">{{ directory.name }}</option>
            {% endfor %}
        </select>
    </div>
    <div id="message" class="col-xs-offset-5 col-xs-7" style="display: none;">
        <p class="text-red"></p>
    </div>
</div>
<div class="form-group">
	<div class="col-xs-12">
        <button class="btn btn-primary pull-right" type="submit">{% lang file_import_btn = "Thực hiện" %}</button>
    </div>
</div>
</form>
<script type="text/javascript">
initVSSelect();
//iCheck for checkbox and radio inputs
$('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
    checkboxClass: 'icheckbox_minimal-blue',
    radioClass: 'iradio_minimal-blue'
});
$('#directory').change(function(){
    if($(this).val() !== '') {
        $('#message').hide();
    }
});
$('#frm-import').submit(function(e) {
    if($('#directory').val() == '') {
        $('#message').text('{% lang noedit file_import_not_choose_directory = "Bạn chưa chọn thư mục cần đồng bộ" %}!');
        $('#message').show();
    }

    var $url = $(this).attr('action');
    $.post($url,$(this).serialize())
    .done(function(data){
        if(data.status == false) {
            $('#message').text(data.message);
            $('#message').show();
        }
        else $(location).reload();
    })
    .fail(function(jqXHR, textStatus) {
        $('#message').text(textStatus);
        $('#message').show();
    })
    e.preventDefault();
});
</script>
