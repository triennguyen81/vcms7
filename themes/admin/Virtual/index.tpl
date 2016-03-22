{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('virtual_index_header',"Quản lý module ảo") }} {% endblock %}
{% block body %}
<div class="col-md-4">
    <div class="box box-info">
        <div class="box-header with-border">
            {% if not edit %}<i data-widget="collapse" class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">{% if not edit %}{{ LANG.t('virtual_create',"Tạo Module Ảo") }}
                {% else %}{{ LANG.t('virtual_edit',"Chỉnh Sửa Module Ảo") }}{% endif %}
            </h3>
        </div>
        <div class="box-body">
            <form action="{{ MODULE_URL }}{% if not edit %}index{% else %}edit{% endif %}" method="post">
            {% if data.getId %}<input type="hidden" name="virtuals_id" value="{{ data.getId }}" />{% endif %}
            <div class="form-group">
                <label>{{ LANG.t('virtual_name',"Tên module") }}</label>
                <input type="text" class="form-control" name="virtuals_name" value="{{ data.getName }}" />
            </div>
            <div class="form-group">
                <label>{{ LANG.t('virtual_class',"Tên lớp") }}</label>
                <input type="text" class="form-control" name="virtuals_class" value="{{ data.getClass }}" />
            </div>
            <div class="form-group">
                <label>{{ LANG.t('virtual_description',"Mô tả") }}</label>
                <textarea class="form-control" name="virtuals_description">{{ data.getDescription }}</textarea>
            </div>
            <div class="form-group">
                <label>{{ LANG.t('virtual_parent_class',"Module vận hành") }}</label>
                <select name="virtuals_parent_class" class="form-control">
                {% for module in modules %}
                    <option value="{{ module }}"{% if data.getClass == module %} selected{% endif %}>{{ module }}</option>
                {% endfor %}
                </select>
                <p class="help-block">{{ LANG.t('virtual_class_help',"Module có tính năng tương tự được chọn để vận hành module ảo") }}</p>
            </div>
            <div class="form-group">
                <label>{{ LANG.t('virtual_status',"Trạng thái") }}</label>
                <div class="radio">
                    <label>
                        <input type="radio" name="virtuals_status" value="1"{{ data.getStatus ? 'checked="checked"' }} /> {{ LANG.t('global_enable',"Kích hoạt") }}
                    </label>
                </div>
                <div class="radio">
                    <label>
                        <input type="radio" name="virtuals_status" value="0"{{ data.getStatus ? 'checked="checked"' }} /> {{ LANG.t('global_disable',"Vô hiệu hóa") }}
                    </label>
                </div>
            </div>
            <button type="submit" name="submit" class="btn btn-primary">
                {% if not edit %}{{ LANG.t('virtual_add_btn',"Thêm mới") }}
                {% else %}{{ LANG.t('virtual_edit_btn',"Sửa") }}{% endif %}
            </button>
            {% if not edit %}<button type="reset" class="btn btn-default">{{ LANG.t('virtual_cancel_btn',"Bỏ qua") }}</button>
            {% else %}<button type="submit" name="cancel" value="1" class="btn btn-default">{{ LANG.t('virtual_cancel_btn',"Bỏ qua") }}</button>{% endif %}
            </form>
        </div>
    </div>
</div>
<div class="col-md-8">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{{ LANG.t('virtual_current_list',"Danh sách đường dẫn") }}</h3>
            <div class="col-md-6 pull-right">
                <form method="post" action="{{ MODULE_URL }}search">
                    <div class="col-md-2">
                        <label>{{ LANG.t('virtual_search',"Tìm kiếm") }}</label>
                    </div>
                    <div class="col-md-8">
                        <input name="keyword" type="text" class="form-control" placeholder="{{ LANG.t('virtual_search_placeholder',"Nhập vào đường dẫn") }}" />
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary">{{ LANG.t('virtual_btn_search',"Tìm") }}</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="box-body no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                <th style="width: 40px;">{{ LANG.t('virtual_id',"ID") }}</th>
                <th>{{ LANG.t('virtual_name') }}</th>
                <th>{{ LANG.t('virtual_class') }}</th>
                <th>{{ LANG.t('virtual_parent_class') }}</th>
                <th>{{ LANG.t('virtual_status') }}</th>
                <th style="width: 40px">{{ LANG.t('virtual_edit_action',"Sửa") }}</th>
                <th style="width: 40px">{{ LANG.t('virtual_delete_action',"Xoá") }}</th>
            </tr>
            {% for item in list %}<tr>
                <td>{{ item.getId }}</td>
                <td>{{ item.getName }}</td>
                <td>{{ item.getClass }}</td>
                <td>{{ item.getParentClass }}</td>
                <td id="td-{{ item.getId }}">{% if item.getStatus %}<a href="javascript:setStatus({{ item.getId }},'disable')" title="{{ LANG.t('global_btn_active',"Trạng thái đang bật, bấm vào đây để TẮT") }}"><i class="fa fa-2x fa-toggle-on">
                    {% else %}<a href="javascript:setStatus({{ item.getId }},'enable')" title="{{ LANG.t('global_btn_disable',"Trạng thái đang tắt, bấm vào đây để BẬT") }}"><i class="fa fa-2x fa-toggle-off">{% endif %}</i></a></td>
                <td><a href="{{ MODULE_URL }}edit/{{ item.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                <td><a href="{{ MODULE_URL }}delete/{{ item.getId }}"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                </tr>
            {% endfor %}
            </table>
        </div>
        <div class="box-footer">{% include 'partials/paging.tpl' %}</div>
    </div>
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/editable.tpl' %}
{% include 'partials/setStatus.tpl' %}
{% endblock %}
