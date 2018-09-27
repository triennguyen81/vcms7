{% extends 'layout.tpl' %}
{% block header %}{% lang currency_index_header = 'Quản lý loại tiền tệ' %} {% endblock %}
{% block body %}
<div class="col-md-4">
    <div class="box box-info">
        <div class="box-header with-border">
            {% if not currency.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not currency.getId %}{% lang currency_create = 'Tạo tiền tệ mới' %}
                {% else %}{% lang currency_edit = 'Chỉnh tiền tệ: ' %}<b>{{ currency.getTitle }}</b>{% endif %}
            </h3>
        </div>
        <div class="box-body">
            <form action="{{ MODULE_URL }}save/{{ currency.getId }}" method="post">
            <div class="form-group">
                <label>{% lang currency_title = 'Tên' %} <smal class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                <input type="text" class="form-control" name="title" value="{{ currency.getTitle }}" />
            </div>
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>{% lang currency_symbol = 'Biểu tượng' %}</label>
                    <input type="text" class="form-control" name="symbol" value="{{ currency.getSymbol }}" />
                </div>
                <div class="col-md-6 form-group">
                    <label>{% lang currency_iso_code = 'Mã ISO' %}</label>
                    <input type="text" class="form-control" name="iso_code" value="{{ currency.getIsoCode }}" />
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>{% lang currency_is_default = 'Mặc định' %}</label>
                    <div class="radio">
                        <label class="no-padding">
                            <input type="radio" name="is_default" value="1"{{ currency.getIsDefault and currency.getIsDefault is defined ? 'checked="checked"' }} class="minimal" /> {% lang global_yes = 'Có' %}
                        </label>
                    </div>
                    <div class="radio">
                        <label class="no-padding">
                            <input type="radio" name="is_default" value="0"{{ currency.getIsDefault is not defined or currency.getIsDefault == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_no = 'Không' %}
                        </label>
                    </div>
                </div>
                <div class="col-md-6 form-group">
                    <label>{% lang global_status = 'Trạng thái' %}</label>
                    <div class="radio">
                        <label class="no-padding">
                            <input type="radio" name="status" value="1"{{ currency.getStatus or currency.getStatus is not defined ? 'checked="checked"' }} class="minimal" /> {% lang global_enable = 'Kích hoạt' %}
                        </label>
                    </div>
                    <div class="radio">
                        <label class="no-padding">
                            <input type="radio" name="status" value="0"{{ currency.getStatus is defined and currency.getStatus == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_disable = 'Vô hiệu hóa' %}
                        </label>
                    </div>
                </div>
            </div>
        </div>
            <div class="box-footer">
                {% if not currency.getId %}<button type="reset" class="btn btn-default"><i class="fa fa-close"></i> {% lang global_ignore = 'Bỏ qua' %}</button>
                {% else %}<a href="{{ MODULE_URL }}" class="btn btn-default"><i class="fa fa-close"></i> {% lang global_ignore = 'Bỏ qua' %}</a>{% endif %}
                <button type="submit" name="submit" class="btn btn-primary pull-right">
                    {% if not currency.getId %}<i class="fa fa-plus"></i> {% lang global_btn_add = 'Thêm' %}
                    {% else %}<i class="fa fa-edit"></i> {% lang global_btn_edit = 'Sửa' %}{% endif %}
                </button>
            </div>
        </form>
        </div>
    </div>
    <div class="col-md-8">
        <div class="box box-info">
            <div class="box-header width-border">
                <i class="fa fa-bars text-light-blue"></i>
                <h3 class="box-title">{% lang currency_list = 'Danh sách tiền tệ' %}</h3>
            </div>
            <div class="box-body">
                {% include 'partials/ajax.messagebox.tpl' %}
                <table class="table table-responsive table-hover table-striped">
                    <tr>
                        <th style="width: 40px">ID</th>
                        <th style="width: 160px">{% lang currency_title = 'Tên loại tiền tệ' %}</th>
                        <th>{% lang currency_symbol = 'Biểu tượng' %}</th>
                        <th style="width: 80px">{% lang currency_iso_code = 'Mã ISO' %}</th>
                        <th style="width: 80px">{% lang currency_is_default = 'Mặc định' %}</th>
                        <th style="width: 80px">{% lang global_status = 'Trạng thái' %}</th>
                        <th style="width: 40px">{% lang global_edit = 'Sửa' %}</th>
                        <th style="width: 40px">{% lang global_delete = 'Xoá' %}</th>
                    </tr>
                {% for row in currencies %}<tr>
                    <td>{{ row.getId }}</td>
                    <td>{{ row.getTitle }}</td>
                    <td>{{ row.getSymbol }}</td>
                    <td>{{ row.getIsoCode }}</td>
                    <td><input type="radio" name="is_default" value="{{ row.getId }}" {{ row.getIsDefault? ' checked' }} class="is-default minimal" /></td>
                    <td><a class="vs-status" data-id="{{ row.getId }}" data-status={{ row.getStatus?'true':'false' }} href="#" title="{% if row.getStatus %}{% lang global_btn_status_enable = 'Trạng thái đang được bật, bấm vào đây để TẮT' %}{% else %}{% lang global_btn_status_disable = 'Trạng thái đang được tắt, bấm vào đây để BẬT' %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ row.getStatus?'on':'off' }}"></i></a></td>
                    <td><a href="{{ MODULE_URL }}editgroup/{{ currency.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                    <td><a href="{{ MODULE_URL }}deletegroup/{{ currency.getId }}"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                    </tr>
                {% endfor %}
                </table>
            </div>
        </div>
</div>
{% endblock %}
{% block custom_js %}
{% include 'Currency/index.js.tpl' %}
{% endblock %}
