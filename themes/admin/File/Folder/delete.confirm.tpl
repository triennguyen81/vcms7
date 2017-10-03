{% extends 'layout.tpl' %}
{% block header %}{% lang file_delete_folder_confirm = 'Xoá thư mục' %}{% endblock %}
{% block body %}
<div class="col-lg-8 col-md-10">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang file_folder_delete_title = 'Xác nhận xoá thư mục' %}</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            <form id="frm-folder-delete" action="{{ MODULE_URL }}folder/confirmdelete{{ returnURL }}" method="post">
            <input type="hidden" name="folder_id" value="{{ folder.getId }}" />
            <input type="hidden" name="parent_id" value="{{ folder.getParentId }}" />
            <p class="help-block">{% lang file_folder_delete_help = 'Bạn đang yêu cầu xoá thư mục <b>%s (#%d)</b>. Thư mục này hiện đang có chứa file và các thư mục con.
            Vui lòng chọn thư mục để <b>chuyển toàn bộ file và thư mục con</b> trong thư mục mà bạn muốn xoá đến thư mục mới. <b>* <u>Lưu ý:</u></b> Không chuyển đến folder con của folder này.</p>' folder.getTitle?folder.getTitle:'<u>Empty</u>' folder.getId %}
            <div class="input-group" style="max-width: 500px">
                <select id="folder-destination" data-placeholder="{% lang file_folder_delete_select = 'Chọn thư mục' %}" name="destination" class="form-control" style="max-width: 400px">
                    <option></option>
                </select>
                <div class="input-group-btn">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-check"></i> {% lang global_confirm = 'Xác nhận' %}</button>
                    <a href="{{ MODULE_URL }}index/{{ folder.getParentId ~ returnURL }}" class="btn btn-default"><i class="fa fa-close"></i> {% lang global_cancel = 'Bỏ qua' %}</a>
                </div>
            </div>
            </form>
        </div>
        <!-- /.box-body -->
    </div>
    <!-- /.box -->
</div>
{% endblock %}
{% block custom_js %}
<script type="text/javascript">
// Apply select2 remote search
$(document).ready(function(){
    $vsAdmin.selectSearch({
        container: $('#folder-destination'),
        url: '{{ MODULE_URL }}folder/suggest{{ returnURL }}',
    });
});
$("#frm-folder-delete").validate({
    rules: {
        destination: {
            required: true
        }
    },
    messages: {
        destination: {
            required: '{% lang file_folder_delete_no_destination = 'Bạn chưa chọn thư mục để chuyển dữ liệu' %}'
        }
    },
    errorPlacement: function(error, element) {
        error.insertAfter('.input-group');
    }
});
</script>
{% endblock custom_js %}
