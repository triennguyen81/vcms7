<div class="col-md-4">
    <div class="box box-info">
        <div class="box-header with-border">
            {% if not edit %}<i data-widget="collapse" class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">{% if not edit %}{% lang virtual_create = 'Tạo Module Ảo' %}
                {% else %}{% lang virtual_edit = 'Chỉnh Sửa Module Ảo' %}{% endif %}
            </h3>
        </div>
        <div class="box-body">
            <form action="{{ MODULE_URL }}{% if not edit %}index{% else %}edit{% endif %}" method="post">
            {% if data.getId %}<input type="hidden" name="id" value="{{ data.getId }}" />{% endif %}
            <div class="form-group">
                <label>{% lang virtual_name = 'Tên module' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                <input type="text" class="form-control" name="name" value="{{ data.getName }}" />
                <p class="help-block">{% lang virtual_name_help = 'Tên module ảo. Ví dụ: Tin tức, Tuyển dụng,...' %}</p>
            </div>
            <div class="form-group">
                <label>{% lang virtual_class = 'Tên lớp' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                <input type="text" class="form-control" name="class" value="{{ data.getClass }}" />
                <p class="help-block">{% lang virtual_class_help = 'Tên class module ảo, dùng để vận hành theo đường dẫn. Chỉ chấp nhận kiểu alphabetical. Ví dụ: news, about,...' %}</p>
            </div>
            <div class="form-group">
                <label>{% lang virtual_description = 'Mô tả' %}</label>
                <textarea class="form-control" name="description">{{ data.getDescription }}</textarea>
                <p class="help-block">{% lang virtual_description_help = 'Mô tả ngắn gọn để gợi nhớ.' %}</p>
            </div>
            <div class="form-group">
                <label>{% lang virtual_parent_class = 'Module vận hành' %}</label>
                <select name="parent_class" class="form-control">
                {% for module in modules %}
                    <option value="{{ module }}"{% if data.getClass == module %} selected{% endif %}>{{ module }}</option>
                {% endfor %}
                </select>
                <p class="help-block">{% lang virtual_parent_class_help = 'Module có tính năng tương tự được chọn để vận hành module ảo.' %}</p>
            </div>
            <div class="form-group">
                <label>{% lang virtual_status = 'Trạng thái' %}</label>
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="status" value="1" {{ data is empty or data.getStatus == 1 ? ' checked' }} class="minimal" /> {% lang global_enable = 'Kích hoạt' %}
                    </label>
                </div>
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="status" value="0" {{ data is not empty and data.getStatus == 0 ? ' checked' }} class="minimal" /> {% lang global_disable = 'Vô hiệu hóa' %}
                    </label>
                </div>
            </div>
            <button type="submit" name="submit" class="btn btn-primary">
                {% if not edit %}{% lang virtual_add_btn = 'Thêm mới' %}
                {% else %}{% lang virtual_edit_btn = 'Sửa' %}{% endif %}
            </button>
            {% if not edit %}<button type="reset" class="btn btn-default">{% lang virtual_cancel_btn = 'Bỏ qua' %}</button>
            {% else %}<button type="submit" name="cancel" value="1" class="btn btn-default">{% lang virtual_cancel_btn = 'Bỏ qua' %}</button>{% endif %}
            </form>
        </div>
    </div>
</div>
