{% extends 'layout.tpl' %}
{% block header %}
    {% if accounting.getId %}{% lang accounting_edit_header = 'Chỉnh sửa tài khoản' %}
    {% else %}{% lang accounting_add_header = 'Tạo tài khoản mới'%}{% endif %}
{% endblock %}
{% block body %}<!-- Default box -->
<form id="frm-pos" name="frm" role="form" action="{{ MODULE_URL }}save/{{ pos.getId }}" method="post">
    <div class="col-lg-12" style="max-width: 1240px;">
        <div class="box box-info">
            <div class="box-header with-border">
                <i class="fa fa-info-circle text-light-blue"></i>
                <h3 class="box-title">
                    {% lang accounting_info_title = 'Thông tin tài khoản' %}
                </h3>
                <div id="sticker" class="pull-right">
                    <div class="pull-right btn-group">
                        <a href="{{ MODULE_URL }}" class="btn btn-default"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</a>
                        {% if not accounting.getId %}
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_create = 'Tạo mới' %}</button>
                        {% else %}
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>
                        {% endif %}
                    </div>
                </div>
            </div>
            <div class="box-body">
                <div class="row">
                    <div class="col-md-4 form-group">
                        <label>Tên tài khoản</label>
                        <input class="form-control" type="text" name="title" value="{{ accounting.getTitle }}">
                    </div>
                    <div class="col-md-2 form-group">
                        <label>Loại đối tượng sở hữu</label>
                        <select name="object_type" class="vs-select form-control">
                            <option value="Admin">Cá nhân</option>
                            <option value="Business">Doanh nghiệp</option>
                            <option value="Pos">Cửa hàng</option>
                        </select>
                    </div>
                    <div class="col-md-3 form-group">
                        <label>Đối tượng</label>
                        <select id="select-object" name="object_type" class="vs-select form-control">
                            <option value="admin">Cá nhân</option>
                            <option value="business">Doanh nghiệp</option>
                            <option value="pos">Cửa hàng</option>
                        </select>
                    </div>
                    <div class="col-md-3 form-group">
                        <label>Tiền tệ</label>
                        <select id="select-object-id" name="object_id" class="form-control">
                            {% for currency in currencies %}
                            <option value="{{ currency.getId }}"{{ currency.getIsDefault?' selected'}}>{{ currency.getTitle }} ({{ currency.getIsoCode }})</option>
                            {% endfor %}
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label>Mô tả</label>
                        <textarea class="form-control" name="description"></textarea>
                    </div>
                    <div class="col-md-2 form-group">
                        <label>{% lang article_status = 'Trạng thái' %}</label>
                        <div>
                            <input type="radio" id="status" name="status" class="minimal" value="0" {% if accounting.getStatus == 0 %} checked {% endif %}> {% lang accounting_disable = 'Khóa' %}
                            <br/>
                            <input type="radio" id="status" name="status" class="minimal" value="1" {% if not data or accounting.getStatus == 1 %} checked {% endif %}> {% lang article_enable = 'Hoạt động' %}
                        </div>
                    </div>
                </div>
            </div>
            <div class="box-footer">
                <div class="pull-right btn-group">
                    <a href="{{ MODULE_URL }}" class="btn btn-default"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</a>
                    {% if not accounting.getId %}
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_create = 'Tạo mới' %}</button>
                    {% else %}
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>
                    {% endif %}
                </div>
            </div>
        </div><!-- /.box -->
    </div>
</form>
{% endblock %}
{% block custom_js %}
    {% include 'Accounting/form.js.tpl' %}
{% endblock %}
