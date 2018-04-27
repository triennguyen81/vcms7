{% extends "layout.tpl" %}

{% block header %}
   {% lang quiz_header_Answer = 'Câu trả lời' %}
{% endblock %}

{% block body %}
<div class="col-md-12">
    <form id="frm-answer" name="frm" role="form" action="{{ MODULE_URL }}SaveQuizAnswer/{{ answer.getId ?: 0 }}/{{ question.getId }}/{{ question.getLectureId }}" method="post">
    <div class="box">
        <div class="box-header with-border">
            {% if not answer.getId %}
                <i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}
                <i class="fa fa-edit text-light-blue"></i>
            {% endif %}
            <h3 class="box-title">
                {% if not answer.getId %}
                    {% lang quiz_create_answer = 'Tạo câu trả lời ' %}
                {% else %}
                    {% lang quiz_edit_answer = 'Chỉnh sửa câu trả lời: ' %} <b>{{ answer.getContent }}</b>
                {% endif %}
            </h3>
            <div id="sticker" class="pull-right">
                <div class="pull-right btn-group">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</button>
                    <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL ~ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) }}indexQuiz/{{ question.getLectureId }}'"><i class="fa fa-reply"></i> {% lang global_cancel = 'Bỏ qua' %}</button>
                </div>
            </div>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-6 form-group">
                    <label for="quiz_title_answer">{% lang quiz_answer = 'Câu trả lời' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class="form-control" id="quiz_title_answer" name="content" value="{{ answer.getContent }}">
                </div>
                <div class="col-md-6 form-group">
                    <label>{% lang quiz_result = 'Kết quả' %}</label>
                    <div class="radio">
                            <input type="radio" name="result" value="1"{{ answer.getResult == 1 ? 'checked = "checked"' }} class="minimal" /> {% lang quiz_enable = "Đúng" %}
                    </div>
                    <div class="radio">
                            <input type="radio" name="result" value="0"{{ answer.getResult == 0 ? 'checked = "checked"' }}  class="minimal" /> {% lang quiz_disable = "Sai" %}
                    </div>
                </div>
                <div class="col-md-6 form-group">
                    <label for="quiz_title_explain">{% lang quiz_explain = 'Giải thích' %}</label>
                    <textarea rows="3" class="form-control vcms-rte" id="quiz_explain" name="explain">{{ answer.getExplain | raw}}</textarea>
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
{% endblock %}
