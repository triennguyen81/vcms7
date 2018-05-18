{% extends "layout.tpl" %}

{% block header %}
    {% lang course_index_header = 'Quản lý khóa học' %}
{% endblock %}

{% block body %}
<div class="col-md-12">
    <form id="frm-course" name="frm" role="form" action="{{ MODULE_URL }}save/{{ course.getId }}" method="post">
        <div class="box">
        <div class="box-header with-border">
            {% if not course.getId %}
                <i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}
                <i class="fa fa-edit text-light-blue"></i>
            {% endif %}
            <h3 class="box-title">
                {% if not course.getId %}
                    {% lang course_create_title = 'Tạo khoá học mới ' %}
                {% else %}
                    {% lang course_edit_title = 'Chỉnh sửa khóa học: ' %} <b>{{ course.getTitle }}</b>
                {% endif %}
            </h3>
            <div id="sticker" class="pull-right">
                <div class="pull-right btn-group">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</button>
                    <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL ~ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) }}'"><i class="fa fa-reply"></i> {% lang global_cancel = 'Bỏ qua' %}</button>
                </div>
            </div>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-6 form-group">
                    <label for="course_title">{% lang course_title = 'Tiêu đề' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class="form-control" id="course_title" name="title" value="{{ course.getTitle }}">
                </div>
                <div class="col-md-6 form-group">
                    <label for="course_subtitle">{% lang course_subtitle = 'Tiêu đề phụ' %}</label>
                    <input type="text" class="form-control" id="course_subtitle" name="subtitle" value="{{ course.getSubtitle }}">
                </div>
                <div class="col-md-4 form-group" style="text-align: center;">
                    <label>{% lang course_teacher = 'Giảng viên' %}</label>
                    <select class="vs-select form-control" name="teacher_id" >
                    {% for  admin in admins %}
                        <option value="{{ admin.getId }}"{{ course.getTeacherId == admin.getId ? 'selected' }}>{{ admin.getLastName ~ ' ' ~ admin.getFirstName }}</option>
                    {% endfor %}
                    </select>
                </div>

                <div class="col-md-4 form-group" style="text-align: center;">
                    <label>{% lang course_type = 'Loại khoá học' %}</label>
                    <div class="checkbox">
                    {% for type,value in constant('VSCourseType::TYPES') %}
                        <label{{ loop.first ? ' class="no-padding"' }}>
                            <input type="radio" name="type" class="minimal" value="{{ type }}"{{ (course.getId and course.getType == type) or (not course.getId and type == constant('VSCourseType::COMMON')) ? ' checked' }}> {{ LANG.t('course_type_' ~ type, value) }}
                        </label>
                    {% endfor %}
                    </div>
                </div>

                <div class="col-md-4 form-group" style="text-align: center;">
                    <label>{% lang global_status = 'Trạng thái' %}</label>
                    <div class="checkbox">
                    {% for status,value in constant('VSCourseStatus::STATUS') %}
                        <label{{ loop.first ? ' class="no-padding"' }}>
                            <input type="radio" name="status" class="minimal" value="{{ status }}"{{ (course.getId and course.getStatus == status) or (not course.getId and status == constant('VSCourseStatus::ACTIVE')) ? ' checked' }}> {{ LANG.t('course_status_' ~ status, value) }}
                        </label>
                    {% endfor %}
                    </div>
                </div>
                <div class="col-md-8 form-group">
                    <label for="course_description">{% lang course_description = 'Mô tả' %}</label>
                    <textarea rows="3" class="form-control vcms-rte" id="course_description" name="description">{{ course.getDescription }}</textarea>
                </div>

                <div class="form-group col-md-4">
                    <label>{% lang article_categories_id = 'Danh mục' %}</label>
                    {% set categoryPrefix = 'courses_' %}
                    {% set data = course %}
                    {% set height = 333 %}
                    {% include 'Category/checklist.tpl' %}
                </div>

                <div class="col-md-4 form-group">
                    <label for="course_price">{% lang course_price = 'Học phí' %}</label>
                    <div class="input-group">
                        <input data-type="price" name="price" data-id="{{ course_price }}" value="{{ course.getPrice }}" style="text-align: right;" data-v-min="0" type="text" class="vsnumber form-control">
                        <span class="input-group-addon">{% lang course_currency_default = 'đ' %}</span>
                    </div>
                </div>
                <div class="clearfix"></div>
                <div class="col-md-6 form-group">
                    <label for="course_goals">{% lang course_goals = 'Mục tiêu khóa học' %}</label>
                    <input type="text" class="form-control" id="course_goals" name="goals" value="{{ course.getGoals }}">
                    <label for="course_rightperson">{% lang course_rightperson = 'Ai có thể tham gia' %}</label>
                    <input type="text" class="form-control" id="course_rightperson" name="rightperson" value="{{ course.getRightPerson }}">
                    <label for="course_requirement">{% lang course_requirement = 'Yêu cầu để tham gia' %}</label>
                    <input type="text" class="form-control" id="course_requirement" name="requirement" value="{{ course.getRequirement }}">
                </div>

                <div class="col-md-6 form-group">
                    {% fileinput REQUEST.vs(0) = course.getId group = 'image'  %}
                </div>
            </div>
            
        </div><!-- /.box-body -->
        
        <div class="box-footer"></div><!-- /.box-footer-->
        </div><!-- /.box -->
    </form>
</div>

{% endblock %}

{% block custom_js %}
{% include 'partials/rte.tpl' %}
{% include 'File/Input/container.js.tpl' %}
{% include 'partials/stick_button_save.js.tpl' %}
{% set categoryPrefix = 'courses_' %}
{% set data = course %}
{% include 'Category/checklist.js.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}autonumeric/autoNumeric.min.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    new AutoNumeric.multiple('.vsnumber', {
        decimalPlaces: {{ SETTING.s('course_price_number_decimal', 0) }}
    });
    // For numeric
    $('#frm-course').submit(function(){
        $('.vsnumber').each(function(){
            $(this).val(AutoNumeric.unformat($(this).val()));
        });
    });
});
</script>
{% endblock %}
