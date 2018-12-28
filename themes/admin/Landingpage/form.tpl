<form action="{{ MODULE_URL }}save/{{ landingpage.getId }}" method="post">
<div class="box box-info">
    <div class="box-header with-border">
        {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
        {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
        <h3 class="box-title">{% if not landingpage.getId %}{% lang landingpage_create = 'Tạo landing page mới' %}
            {% else %}{% lang landingpage_edit = 'Sửa landing page: ' %}<b>{{ landingpage.getName }}</b>{% endif %}
        </h3>
    </div>
    <div class="box-body">
        <div class="form-group">
            <label>{% lang landingpage_name = 'Tên' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
            <input type="text" class="form-control" name="title" value="{{ landingpage.getName }}" />
            <p class="help-block">{% lang landingpage_name_help = 'Nhập vào tên để dễ phân biệt và ghi nhớ' %}.
        </div>
        <div class="form-group">
            <label>{% lang landingpage_domain = 'Domain' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
            <input type="text" class="form-control" name="domain" value="{{ landingpage.getLocation }}" />
            <p class="help-block">{% lang landingpage_location_help = 'Tên miền vận hành landing page. Ví dụ: landingpage.vietsol.net' %}</p>
        </div>
        <div class="form-group">
            <label>{% lang landingpage_theme = 'Giao diện' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
            <input type="text" class="form-control" name="theme" value="{{ landingpage.getUsername }}" />
            <p class="help-block">{% lang landingpage_theme_help = 'Giao diện sử dụng cho landing page.' %}</p>
        </div>
        <div class="form-group">
            <label>{% lang landingpage_description = 'Mô tả' %}</label>
            <textarea rows="3" class="form-control" name="description">{{ landingpage.getDescription }}</textarea>
        </div>
        <div class="row">
            <div class="col-xs-4"><label>{% lang global_status = 'Trạng thái' %}</label>
                <div class="checkbox">
                    <div class="radio">
                        <label class="no-padding">
                            <input type="radio" name="status" value="1"{{ category.getStatus or category.getStatus is not defined ? 'checked="checked"' }} class="minimal" /> {% lang global_enable = 'Kích hoạt' %}
                        </label>
                    </div>
                    <div class="radio">
                        <label class="no-padding">
                            <input type="radio" name="status" value="0"{{ category.getStatus is defined and category.getStatus == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_disable = 'Vô hiệu hóa' %}
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- .box-body -->
    <div class="box-footer">
        <div class="pull-right btn-group">
            <a href="{{ MODULE_URL }}" class="btn btn-default" title="{% lang noedit global_btn_cancel = 'Bỏ qua' %}"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</a>
            <button type="submit" name="submit" class="btn btn-primary">
                <i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}
            </button>
        </div>
    </div><!-- .box-footer -->
</div>
</form>
