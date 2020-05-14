{% extends 'layout.tpl' %}
{% block header %}
    {% lang converter_header = 'Chuyển đổi dữ liệu' %}
{% endblock %}
{% block body %}
<div class="col-md-12" style="max-width: 400px">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">Nhập đường dẫn gốc</h3>
        </div>
        <div class="box-body">
            <form action="{{ MODULE_URL }}domain/{{ REQUEST.vs(2) }}"  method="post">
                <p>Nhập đường dẫn có chứa giao thức và tên miền cho domain cần chuyển đổi internal link.</p>
                <div class="form-group">
                    <input type="text" name="domain" class="form-control" placeholder="http://example.com/">
                </div>
                <button type="submit" class="btn btn-primary"><i class="fa fa-check"></i> Bắt đầu</button>
            </form>
        </div>
    </div>
</div>
{% endblock %}