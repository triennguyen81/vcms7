{% extends 'layout.tpl' %}
{% block header %}{% lang virtual_index_header = "Quản lý module ảo" %} {% endblock %}
{% block body %}
<div class="col-md-4">
    <div class="box box-info">
        <div class="box-header with-border">
            {% if not edit %}<i data-widget="collapse" class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">{% if not edit %}{% lang virtual_create = "Tạo Module Ảo" %}
                {% else %}{% lang virtual_edit = "Chỉnh Sửa Module Ảo" %}{% endif %}
            </h3>
        </div>
        <div class="box-body">
            <form action="{{ MODULE_URL }}{% if not edit %}index{% else %}edit{% endif %}" method="post">
            {% if data.getId %}<input type="hidden" name="virtuals_id" value="{{ data.getId }}" />{% endif %}
            <div class="form-group">
                <label>{% lang virtual_name = "Tên module" %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                <input type="text" class="form-control" name="virtuals_name" value="{{ data.getName }}" />
                <p class="help-block">{% lang virtual_name_help = "Tên module ảo. Ví dụ: Tin tức, Tuyển dụng,..." %}</p>
            </div>
            <div class="form-group">
                <label>{% lang virtual_class = "Tên lớp" %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                <input type="text" class="form-control" name="virtuals_class" value="{{ data.getClass }}" />
                <p class="help-block">{% lang virtual_class_help = "Tên class module ảo, dùng để vận hành theo đường dẫn. Chỉ chấp nhận kiểu alphabetical. Ví dụ: news, about,..." %}</p>
            </div>
            <div class="form-group">
                <label>{% lang virtual_description = "Mô tả" %}</label>
                <textarea class="form-control" name="virtuals_description">{{ data.getDescription }}</textarea>
                <p class="help-block">{% lang virtual_description_help = "Mô tả ngắn gọn để gợi nhớ." %}</p>
            </div>
            <div class="form-group">
                <label>{% lang virtual_parent_class = "Module vận hành" %}</label>
                <select name="virtuals_parent_class" class="form-control">
                {% for module in modules %}
                    <option value="{{ module }}"{% if data.getClass == module %} selected{% endif %}>{{ module }}</option>
                {% endfor %}
                </select>
                <p class="help-block">{% lang virtual_parent_class_help = "Module có tính năng tương tự được chọn để vận hành module ảo." %}</p>
            </div>
            <div class="form-group">
                <label>{% lang virtual_status = "Trạng thái" %}</label>
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="virtuals_status" value="1"{{ data.getStatus ? 'checked="checked"' }} class="minimal" /> {% lang global_enable = "Kích hoạt" %}
                    </label>
                </div>
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="virtuals_status" value="0"{{ data.getStatus ? 'checked="checked"' }} class="minimal" /> {% lang global_disable = "Vô hiệu hóa" %}
                    </label>
                </div>
            </div>
            <button type="submit" name="submit" class="btn btn-primary">
                {% if not edit %}{% lang virtual_add_btn = "Thêm mới" %}
                {% else %}{% lang virtual_edit_btn = "Sửa" %}{% endif %}
            </button>
            {% if not edit %}<button type="reset" class="btn btn-default">{% lang virtual_cancel_btn = "Bỏ qua" %}</button>
            {% else %}<button type="submit" name="cancel" value="1" class="btn btn-default">{% lang virtual_cancel_btn = "Bỏ qua" %}</button>{% endif %}
            </form>
        </div>
    </div>
</div>
<div class="col-md-8">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang virtual_current_list = "Danh sách module" %}</h3>
        </div>
        <div class="box-body no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                <th style="width: 40px;">{% lang virtual_id = "ID" %}</th>
                <th>{% lang virtual_name %}</th>
                <th>{% lang virtual_class %}</th>
                <th>{% lang virtual_parent_class %}</th>
                <th>{% lang virtual_status %}</th>
                <th style="width: 40px">{% lang virtual_edit_action = "Sửa" %}</th>
                <th style="width: 40px">{% lang virtual_delete_action = "Xoá" %}</th>
            </tr>
            {% for item in list %}<tr>
                <td>{{ item.getId }}</td>
                <td>{{ item.getName }}</td>
                <td>{{ item.getClass }}</td>
                <td>{{ item.getParentClass }}</td>
                <td id="td-{{ item.getId }}">{% if item.getStatus %}<a href="javascript:setStatus({{ item.getId }},'disable')" title="{% lang noedit global_btn_active = "Trạng thái đang bật, bấm vào đây để TẮT" %}"><i class="fa fa-2x fa-toggle-on">
                    {% else %}<a href="javascript:setStatus({{ item.getId }},'enable')" title="{% lang noedit global_btn_disable = "Trạng thái đang tắt, bấm vào đây để BẬT" %}"><i class="fa fa-2x fa-toggle-off">{% endif %}</i></a></td>
                <td><a title="{% lang noedit virtual_edit_item = "Chỉnh sửa module này" %}" href="{{ MODULE_URL }}edit/{{ item.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                <td><a title="{% lang noedit virtual_delete_item = "Xoá module này" %}" href="{{ MODULE_URL }}delete/{{ item.getId }}"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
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
