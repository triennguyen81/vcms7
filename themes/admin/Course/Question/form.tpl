{% extends "layout.tpl" %}

{% block header %}
    {% lang course_index_header = 'Quản lý khóa học' %}
{% endblock %}

{% block body %}
<div class="col-md-12">
    <form id="question" name="frm" role="form" action="{{ MODULE_URL }}saveQuestion/{{ question.getId }}" method="post">
    <div class="box">
        <div class="box-header with-border">
            {% if not question.getId %}
                <i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}
                <i class="fa fa-edit text-light-blue"></i>
            {% endif %}
            <h3 class="box-title">
                {% if not question.getId %}
                    {% lang course_question_create_title = 'Tạo câu hỏi mới' %}
                {% else %}
                    {% lang course_question_edit_title = 'Chỉnh sửa câu hỏi: ' %} <b>{{ question.getTitle }}</b>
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
                    <label for="course_title">{% lang course_question_title = 'Tiêu đề' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                    <input autocomplete="off" type="text" class="form-control" id="course_questions_title" name="title" value="{{ question.getTitle }}">
                </div>
                <div class="col-md-6 form-group">
                    <label for="course_questions_author_id  ">{% lang course_questions_author_id = 'Tác giả' %}</label>
                   <div class="input-group">
                               <select name="author_id" class="form-control">
                                   <option>--- Chọn tác giả ---</option>
                                   {% for key, admin in listAdmin %}
                                   <option value="{{ admin.getId }}" {{ question.getAuthorId == admin.Id ? ' selected' }}>{{ admin.getFirstName }}</option>
                                   {% endfor %}
                               </select>
                           </div>
                </div>
                <div class="col-md-12 form-group">
                    <label for="course_question_description">{% lang course_question_description = 'Mô tả' %}</label>
                    <textarea rows="3" class="form-control vcms-rte" id="course_description" name="content">{{ question.getContent }}</textarea>
                </div>
                <div class="col-md-6 form-group">
                    <label for="course_questions_course_id  ">{% lang course_questions_course_id = 'Khoá học' %}</label>
                   <div class="input-group">
                               <select name="course_id" class="form-control">
                                   <option>-- Chọn khóa học --</option>
                                   {% for key, course in listCourse %}
                                   <option value="{{ course.getId }}" {{ question.getCourseId == course.getId ? ' selected' }}>{{ course.getTitle }}</option>
                                   {% endfor %}
                               </select>                                
                           </div>
                </div>
                <div class="col-md-6 form-group">
                    <label>{% lang global_status = 'Trạng thái' %}</label>
                    <div class="checkbox">
                    {% for status,value in constant('VSCourseStatus::STATUS') %}
                        <label{{ loop.first ? ' class="no-padding"' }}>
                            <input type="radio" name="status" class="minimal" value="{{ status }}"{{ (course.getId and course.getStatus == status) or (not course.getId and status == constant('VSCourseStatus::ACTIVE')) ? ' checked' }}> {{ LANG.t('course_status_' ~ status, value) }}
                        </label>
                    {% endfor %}
                    </div>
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
