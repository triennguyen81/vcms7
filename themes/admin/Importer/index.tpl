{% extends 'layout.tpl' %}
{% block header %}
    {% lang importer_header = "Chuyển đổi dữ liệu" %}
{% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang importer_title = "Chuyển đổi dữ liệu" %}</h3>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="form-group col-md-5">
                    <label>Bảng dữ liệu nguồn</label>
                    <input id="src-table-name" class="form-control" type="text" name="table_name" placeholder="Nhập vào tên bảng dữ liệu" />
                    <p class="help-block">Tên bảng dữ liệu mà bạn muốn chuyển đổi.</p>
                </div>
                <div class="form-group col-md-5">
                    <label>Bảng dữ liệu đích</label>
                    <input id="des-table-name" class="form-control" type="text" name="table_name" placeholder="Nhập vào tên bảng dữ liệu" />
                    <p class="help-block">Tên bảng dữ liệu mà bạn muốn nạp dữ liệu.</p>
                </div>
                <div class="form-group col-md-2">
                    <label>&nbsp;</label>
                    <button id="btn-access-table" type="button" class="form-control btn btn-info btn-flat">Truy xuất</button>
                </div>
            </div>
            <div class="row" id="columns-container">
            </div>
        </div>
    </div>
</div>
{% endblock %}
{% block custom_js %}
<script type="text/javascript">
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
