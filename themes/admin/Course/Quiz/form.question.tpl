{% extends "layout.tpl" %}

{% block header %}
   {% lang quiz_header_Q = 'Câu hỏi' %}
{% endblock %}

{% block body %}
<div class="col-md-12">
    <form id="frm-question" name="frm" role="form" action="{{ MODULE_URL }}SaveQuizQuestion/{{ question.getId ?: 0 }}/{{ lecture.getId }}" method="post">

    <div class="box">
        <div class="box-header with-border">
            {% if not question.getId %}
                <i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}
                <i class="fa fa-edit text-light-blue"></i>
            {% endif %}
            <h3 class="box-title">
                {% if not question.getId %}
                    {% lang quiz_create_question = 'Tạo câu hỏi mới ' %}
                {% else %}
                    {% lang quiz_edit_question = 'Chỉnh sửa câu hỏi: ' %} <b>{{ question.getContent }}</b>
                {% endif %}
            </h3>
            <div id="sticker" class="pull-right">
                <div class="pull-right btn-group">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</button>
                    <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL ~ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) }}indexQuiz/{{ lecture.getId }}'"><i class="fa fa-reply"></i> {% lang global_cancel = 'Bỏ qua' %}</button>
                </div>
            </div>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-6 form-group">
                    <label for="quiz_title">{% lang quiz_question = 'Câu hỏi' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class="form-control" id="quiz_title" name="content" value="{{ question.getContent }}">
                </div>

               <div class="col-md-6 form-group">
                    <label for="quiz_order">{% lang quiz_order = 'Thứ tự' %}</label>
                        <input type="number" class="form-control" id="quiz_order" name="order" value="{{ question.getOrder }}">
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
