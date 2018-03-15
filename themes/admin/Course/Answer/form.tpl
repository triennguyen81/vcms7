{% extends "layout.tpl" %}

{% block header %}
    {% lang course_index_header = 'Quản lý khóa học' %}
{% endblock %}

{% block body %}
<div class="col-md-12">
    <form id="answer" name="frm" role="form" action="{{ MODULE_URL }}saveAnswer/{{ answer.getId }}" method="post">
    <div class="box">
        <div class="box-header with-border">
            {% if not answer.getId %}
                <i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}
                <i class="fa fa-edit text-light-blue"></i>
            {% endif %}
            <h3 class="box-title">
                {% if not answer.getId %}
                    {% lang course_answers_create_title = 'Tạo câu trả lời mới' %}
                {% else %}
                    {% lang course_answers_edit_title = 'Chỉnh sửa câu trả lời' %} <b>{{ answer.getTitle }}</b>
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
              <div class="col-md-3 form-group">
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
                <div class="col-md-9 form-group">
                    <label for="course_answers_question_id  ">{% lang course_answers_question_id = 'Câu Hỏi' %}</label>
                   <div class="input-group">
                    <select name="question_id">
                       <option value="{{question.getId}}">{{ question.getContent }}</option>

                    </select>
                              
                                   
              
                           </div>
                </div>
                <div class="col-md-12 form-group">
                    <label for="course_question_description">{% lang course_answer_content = 'Nội dung' %}</label>
                    <textarea rows="3" class="form-control vcms-rte" id="course_description" name="content">{{ answer.getContent }}</textarea>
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
