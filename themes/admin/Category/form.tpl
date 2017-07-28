{% hasperm 'category/edit' 'category/add' %}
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
        <div class="form-group">
            <label>{% lang category_parent_id = 'Danh mục cha' %} <small class="label bg-red">{% lang category_required = 'Bắt buộc' %}</small></label>
            <select class="form-control select2" id="parent_id" name="parent_id">
                {% for key, row in categories %}
                <option value="{{ row.getId }}"{% if row.getId == category.getParentId %} selected{% endif %}>{{ row.getCategoryTitle() }}</option>
                {% endfor %}
            </select>
        </div>
        <div class="form-group">
            <label for="intro">{% lang category_intro = 'Intro' %}</label>
            <textarea rows="3" class="form-control vcms-rte" id="intro" name="intro" placeholder="">{{ category.getIntro }}</textarea>
        </div>
        {% if SETTING.s(REQUEST.vs(2) ~ '_category_file_image' , '0') %}
            <div class="box box-danger">
            <div class="box-header with-border">
              <h3 class="box-title"><i class="fa fa-circle-o text-red"></i> Chọn hình tiêu biểu cho category</h3>
              <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-plus"></i>
                </button>
              </div>
            </div>
            <div class="box-body">
        <p class="help-block">{{ LANG.t(REQUEST.vs(2) ~ '_image_help', "Chọn hình ảnh từ danh sách file và sau đó check chọn ảnh làm hình đại diện (góc trên bên trái ở mỗi hình)") }}.</p>
            {% set fileSettingGroup = REQUEST.vs(2) ~ '_category' %}
            {% include "File/data.tpl" %}
        
        </div>
        </div>
        {% endif %}
        {% if SETTING.s(REQUEST.vs(2) ~ '_category_file_icon' , '0') %}
            {% set fileObjectType = 'category_icon' %}
            {% set fileSettingGroup = REQUEST.vs(2) ~ '_category_icon' %}
            {% set listFiles = listFilesIcon %}
            <div class="box box-danger">
            <div class="box-header with-border">
              <h3 class="box-title"><i class="fa fa-circle-o text-red"></i> Chọn icon cho category</h3>
              <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-plus"></i>
                </button>
              </div>
            </div>
            <div class="box-body">{% include "File/data.tpl" %}
            </div>
            </div>
            
        {% endif %}
        {% if SETTING.s(REQUEST.vs(2) ~ '_allow_select_attribute', 0) %}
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
{% endperm %}
