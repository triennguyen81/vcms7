{% hasperm 'accounting/category/edit' 'accounting/category/add' %}
<!-- Default box -->
<form id="frm" name="frm" role="form" action="{{ MODULE_URL }}savecategory/{{ category.getId }}" method="post">
<div class="box">
    <div class="box-header with-border">
        {% if not category.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
        {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
        <h3 class="box-title">
            {% if not category.getId %}{% lang accounting_category_create_title = 'Tạo hạng mục mới' %}
            {% else %}{% lang accounting_category_edit_title = 'Chỉnh sửa hạng mục: ' %} <b>{{ category.getTitle }}</b>{% endif %}
        </h3>
        <div id="sticker" class="pull-right">
            <div class="btn-group pull-right">
                <button type="button" name="cancel" class="btn btn-default" onclick="location.href='{{ MODULE_URL }}categories'"><i class="fa fa-close"></i> {% lang global_cancel = 'Bỏ qua' %}</button>
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</button>
            </div>
        </div>
    </div><!-- .box-header -->
    <div class="box-body">
        <div class="form-group">
            <label for="title">{% lang accounting_category_title = 'Tiêu đề' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
            <input type="text" class="form-control" id="title" name="title" value="{{ category.getTitle }}">
        </div>
        {% if ADMIN.isRoot %}
        <div class="form-group">
            <label for="key">{% lang accounting_category_key = 'Khoá' %}</label>
            <input type="text" class="form-control" id="key" name="key" value="{{ category.getKey }}">
        </div>
        {% endif %}
        {% if SETTING.s('accounting_category_multi_level', 0) %}
        <div class="form-group">
            <label>{% lang accounting_category_parent_id = 'Hạng mục cha' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
            <select class="form-control select2" id="parent_id" name="parent_id">
                {% for key, row in categories %}
                <option value="{{ row.getId }}"{% if row.getId == category.getParentId %} selected{% endif %}>{{ row.getCategoryTitle() }}</option>
                {% endfor %}
            </select>
        </div>
        {% endif %}
        <div class="form-group">
            <label for="description">{% lang accounting_category_description = 'Mô tả' %}</label>
            <textarea id="description" name="description" rows="3" class="form-control">{{ category.getIntro }}</textarea>
        </div>
        <div class="form-group">
            <label>{% lang accounting_category_is_operating = 'Giao dịch vận hành' %}</label>
            <div class="checkbox">
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="is_operating" value="1"{{ category.getIsOperating or category.getIsOperating is not defined ? 'checked="checked"' }} class="minimal" /> {% lang global_yes = "Có" %}
                    </label>
                </div>
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="is_operating" value="0"{{ category.getIsOperating is defined and category.getIsOperating == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_no = "Không" %}
                    </label>
                </div>
            </div>
            <p class="help-block">{% lang accounting_category_is_operating_help = 'Nhằm xác định các giao dịch trong hạng mục được tính vào giao dịch vận hành kinh doanh để tính toán lợi nhuận' %}.</p>
        </div>
        <div class="form-group">
            <label>{% lang category_status = 'Trạng thái' %}</label>
            <div class="checkbox">
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="status" value="1"{{ category.getStatus or category.getStatus is not defined ? 'checked="checked"' }} class="minimal" /> {% lang global_enable = "Kích hoạt" %}
                    </label>
                </div>
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="status" value="0"{{ category.getStatus is defined and category.getStatus == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_disable = "Vô hiệu hóa" %}
                    </label>
                </div>
            </div>
        </div>
    </div><!-- .box-body -->
    <div class="box-footer">
        <div class="btn-group pull-right">
            <button type="button" name="cancel" class="btn btn-default" onclick="location.href='{{ MODULE_URL }}categories }}'"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</button>
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>
        </div>
    </div>
</div>
</form>
<!-- /.box -->
{% endperm %}
