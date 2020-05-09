{% extends 'layout.tpl' %}
{% block header %}
    {% lang converter_header = 'Chuyển đổi dữ liệu' %}
{% endblock %}
{% block body %}
<div class="col-md-12" style="max-width: 400px">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">Upload file</h3>
        </div>
        <div class="box-body">
            <form action="{{ MODULE_URL }}upload/{{ REQUEST.vs(2) }}"  method="post" enctype="multipart/form-data">
                <p>Upload file để bắt đầu thực hiện chuyển đổi dữ liệu. Hoặc chọn các file đã upload bên dưới.</p>
                <div class="form-group">
                    <input type="file" name="file_upload" class="form-control">
                </div>
                {% for file in uploadedFiles %}
                <div class="form-group">
                    <div class="input-group">
                        <div class="input-group-addon">{{ file.name }}</div>
                        <span class="input-group-btn"><a class="btn btn-info" href="{{ MODULE_URL }}convert/{{ REQUEST.vs(2) }}&page=1&file={{ file.name }}">Select</a></span>
                    </div>
                </div>
                {% endfor %}
                <button type="submit" class="btn btn-primary"><i class="fa fa-check"></i> Bắt đầu</button>
            </form>
        </div>
    </div>
</div>
{% endblock %}
{% block custom_js %}
<script>
$('#btn-access-table').click(function(){
    var $url = '{{ MODULE_URL }}getcolumns/'+$('#src-table-name').val()+'/'+$('#des-table-name').val();
    $.get($url)
    .done(function(data) {
        $("#columns-container").html(data);
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});
</script>
{% endblock %}
