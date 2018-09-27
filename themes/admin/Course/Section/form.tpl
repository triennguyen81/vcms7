{% extends "layout.tpl" %}

{% block header %}
    {% lang course_content_index_header = 'Quản lý nội dung khóa học' %} [{{ course.getTitle }}]
{% endblock %}

{% block body %}
<div class="col-md-12">
    <form id="frm-section" name="frm" role="form" action="{{ MANAGE_URL }}saveSection/{{ section.getId }}" method="post">
        <div class="box">
            <div class="box-header with-border">
                {% if not section.getId %}
                    <i class="fa fa-plus-circle text-light-blue"></i>
                {% else %}
                    <i class="fa fa-edit text-light-blue"></i>
                {% endif %}
                <h3 class="box-title">
                {% if not section.getId %}
                    {% lang section_create_title = 'Tạo Chương Mới' %}
                {% else %}
                    {% lang section_edit_title = 'Chỉnh sửa Chương: ' %} <b>{{ section.getId }}</b>
                {% endif %}
                </h3>
                <div id="sticker" class="pull-right">
                    <div class="pull-right btn-group">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</button>
                        <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MANAGE_URL }}content'"><i class="fa fa-reply"></i> {% lang global_cancel = 'Bỏ qua' %}</button>
                    </div>
                </div>
            </div>
            <div class="box-body">
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label for="section_title">{% lang section_title = 'Tiêu đề' %}
                        <small class="label bg-red">{% lang section_required = 'Bắt buộc' %}</small></label>
                        <input type="text" class="form-control" id="section_title" name="title" value="{{ section.getTitle }}"/>
                    </div>
                    <div class="col-md-2 form-group">
                        <label for="section_order">{% lang section_order = 'Thứ tự chương' %}</label>
                        <input type="text" class="form-control" id="section_order" name="order" value="{{ section.getOrder }}"/>
                    </div>
                    <div class="clearfix"></div>
                    <div class="col-md-6 form-group">
                        <label for="section_introduce">{% lang section_introduce = 'Mô tả Chương' %}</label>
                        <textarea rows="3" class="form-control" id="section_introduce" name="introduce" value="{{ section.getIntroduce }}">{{ section.getIntroduce }}</textarea>
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="section_result">{% lang section_result = 'Kết quả thu được' %}</label>
                        <textarea rows="3" class="form-control" id="section_result" name="result" value="{{ section.getResult }}">{{ section.getResult }}</textarea>
                    </div>
                    <div class="col-md-12 form-group">
                        <label class="no-margin">{% lang global_status = 'Trạng thái' %}</label>
                        <div class="radio">
                            <label class="no-padding">
                                <input type="radio" name="status" value="1"{{ section.getStatus or data is not defined ? 'checked="checked"' }} class="minimal" /> {% lang global_enable = 'Kích hoạt' %}
                            </label>
                        </div>
                        <div class="radio">
                            <label class="no-padding">
                                <input type="radio" name="status" value="0"{{ data is defined and section.getStatus == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_disable = 'Vô hiệu hóa' %}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- .box-body -->
    </form><!-- .box-footer-->
</div><!-- .col-md-12 -->
{% endblock %}

{% block custom_js %}
{% include 'partials/stick_button_save.js.tpl' %}
{% endblock %}