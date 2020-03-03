{% if ((ADMIN.hasPermission('category/' ~ module ~ '/edit') and REQUEST.vs(1) == 'edit') or ADMIN.hasPermission('category/' ~ module ~ '/add')) %}
<!-- Default box -->
<form id="frm" name="frm" role="form" action="{{ MODULE_URL }}{% if not category.getId %}index{%else%}edit{% endif %}/{{ module }}" method="post" enctype="multipart/form-data">
{% if category.getId %}<input type="hidden" id="id" name="id" value="{{ category.getId }}" />{% endif %}
<div class="box">
    <div class="box-header with-border">
        {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
        {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
        <h3 class="box-title">
            {% if not edit %}{% lang category_create_title = 'Tạo Danh mục mới' %}
            {% else %}{% lang category_edit_title = 'Chỉnh sửa Danh mục: ' %} <b>{{ category.getTitle }}</b>{% endif %}
        </h3>
        <div id="sticker" class="pull-right">
            <div class="btn-group pull-right">
                <button type="button" name="cancel" class="btn btn-default" onclick="location.href='{{ MODULE_URL }}index/{{ REQUEST.vs(2) }}'"><i class="fa fa-close"></i> {% lang category_cancel = 'Bỏ qua' %}</button>
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang category_save = 'Lưu' %}</button>
            </div>
        </div>
    </div><!-- .box-header -->
    <div class="box-body">
        <div class="form-group">
            <label for="title">{% lang category_title = 'Tiêu đề' %} <small class="label bg-red">{% lang category_required = 'Bắt buộc' %}</small></label>
            <input type="text" class="form-control inputSlug" id="title" name="title" placeholder="" value="{{ category.getTitle }}">
        </div>
        <div class="form-group">
            <label for="slug">{% lang category_slug = 'SEO link' %} <small class="label bg-red">{% lang category_required = 'Bắt buộc' %}</small></label>
            <input type="text" class="form-control returnSlug" id="slug" name="slug" placeholder="" value="{{ category.getSlug }}"/>
        </div>
        {% if SETTING.s(REQUEST.vs(2) ~ '_category_show_key', 0) %}
        <div class="form-group">
            <label for="key">{{ LANG.t(REQUEST.vs(2)~'_category_key', 'Khóa') }}</label>
            <input type="text" class="form-control" id="key" name="key" placeholder="" value="{{ category.getKey }}"/>
            <p>{{ LANG.t(REQUEST.vs(2)~'_category_key_help', 'Dành để truy xuất theo khóa') }}.</p>
        </div>
        {% endif %}
        <div class="form-group">
            <label>{% lang category_parent_id = 'Danh mục cha' %} <small class="label bg-red">{% lang category_required = 'Bắt buộc' %}</small></label>
            <select class="form-control select2" id="parent_id" name="parent_id">
                {% for key, row in categories %}
                <option value="{{ row.getId }}"{% if row.getId == category.getParentId or row.getId == selectedCategoryId %} selected{% endif %}>{{ row.getCategoryTitle() }}</option>
                {% endfor %}
            </select>
        </div>
        <div class="form-group">
            <label for="intro">{{ LANG.t(REQUEST.vs(2)~'_category_intro', 'Mô tả') }}</label>
            <textarea rows="3" class="form-control vcms-rte" id="intro" name="intro" placeholder="">{{ category.getIntro }}</textarea>
        </div>
        {% if SETTING.s(REQUEST.vs(2) ~ '_category_fileinput_show_image', 0) %}
        <p class="help-block">{{ LANG.t(REQUEST.vs(2) ~ '_image_help', "Chọn hình ảnh từ danh sách file và sau đó check chọn ảnh làm hình đại diện (góc trên bên trái ở mỗi hình)") }}.</p>
        {% endif %}
        {% fileinput 'category' = category.getId group='image' responsive=false alternate=REQUEST.vs(2) %}
        {% fileinput 'category' = category.getId group='icon' responsive=false alternate=REQUEST.vs(2) %}
        {% if SETTING.s(REQUEST.vs(2) ~ '_category_allow_select_attribute', 0) %}
        <div id="product_attributes" class="tab-pane">
            {% include 'Category/attribute.tpl' %}
        </div><!-- #product_attributes -->
        {% endif %}
        <div class="form-group">
            <label for="title_tag">{% lang category_title_tag = 'Tag tiêu đề' %}</label>
            <input type="text" class="form-control" id="title_tag" name="title_tag" placeholder="" value="{{ category.getTitleTag }}"/>
        </div>
        <div class="form-group">
            <label for="keyword">{% lang global_meta_keyword = 'Thẻ Meta keyword' %}</label>
            <input type="text" class="form-control" id="keyword" name="keyword" placeholder="" value="{{ category.getKeyword }}"/>
        </div>
        <div class="form-group">
            <label for="description">{% lang global_meta_description = 'Thẻ Meta description' %}</label>
            <input type="text" class="form-control" id="description" name="description" placeholder="" value="{{ category.getDescription }}"/>
        </div>
        <div class="row">
            <div class="col-xs-4"><label>{% lang category_status = 'Trạng thái' %}</label>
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
        <div class="btn-group pull-right">
            <button type="button" name="cancel" class="btn btn-default" onclick="location.href='{{ MODULE_URL }}index/{{ REQUEST.vs(2) }}'"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</button>
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>
        </div>
    </div>
</div>
</form>
<!-- /.box -->
{% endif %}
