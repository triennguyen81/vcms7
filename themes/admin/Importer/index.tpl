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
            <div class="form-group">
                <label>Bảng dữ liệu</label>
                <input class="form-control" type="text" name="table_name" placeholder="Nhập vào tên bảng dữ liệu" />
                <p class="help-block">Tên bảng dữ liệu mà bạn muốn chuyển đổi</p>
            </div>
        </div>
    </div>
</div>
{% endblock %}
