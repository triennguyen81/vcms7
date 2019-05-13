{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/timepicker/bootstrap-timepicker.min.css">
{% endblock %}
{% block header %}
    {{ LANG.t(REQUEST.vs(0) ~ '_header', 'Quản lý Bài tập') }}
{% endblock %}
{% block body %}
<div class="col-md-12">
    <!-- Default box -->
    <form id="frm-exercise" name="frm" role="form" action="{{ MODULE_URL }}saveexercise/{{ exercise.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}" method="post" enctype="multipart/form-data">
    <div class="box">
        <div class="box-header with-border">
            {% if exercise.getId %}<i class="fa fa-edit text-light-blue"></i>
            {% else %}<i class="fa fa-plus-circle text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if exercise.getId %}{% lang elearning_edit_exercise_title = 'Chỉnh sửa Bài tập: ' %} <b>{{ exercise.getTitle }}</b>
                {% else %}{% lang elearning_create_exercise_title = 'Tạo Bài tập mới' %}{% endif %}
            </h3>
            <div id="sticker" class="pull-right">
                <div class="pull-right btn-group">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</button>
                    <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL }}exercises{{ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) }}'"><i class="fa fa-reply"></i> {% lang global_cancel = 'Bỏ qua' %}</button>
                </div>
            </div>
        </div><!-- .box-header -->
        <div class="box-body">
            <div class="row">
                <div class="col-md-8">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="title">{% lang elearning_exercise_title = 'Tiêu đề' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                                <input type="text" class="form-control inputSlug" id="title" name="title" placeholder="{% lang noedit elearning_exercise_title_placeholder = 'Nhập vào tên bài tập' %}" value="{{ exercise.getTitle }}">
                                <p class="help-block">{% lang elearning_exercise_title_help = 'Nhập tên gợi nhớ để dễ tìm kiếm' %}.</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>{% lang exercise_teacher = 'Giảng viên' %}</label>
                                <select name="teacher_id" class="form-control select2">
                                    {% for teacher in teachers %}
                                    <option value="{{ teacher.getId }}"{{ exercise.getTeacherId == teacher.getId?' selected':'' }}>{{ teacher.getName }}</option>
                                    {% endfor %}
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="intro">{% lang elearning_exercise_intro = 'Giới thiệu ngắn' %}</label>
                                <textarea rows="3" class="form-control" id="intro" name="intro" placeholder="">{{ exercise.getIntro }}</textarea>
                                <p class="help-block">{% lang elearning_exercise_intro_help = 'Thông tin ghi chú hay giới thiệu để dễ nhận diện' %}.</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>{% lang elearning_exercise_status = 'Trạng thái' %}</label>
                                <div>
                                    <input type="radio" id="status" name="status" class="minimal" value="0" {% if exercise.getStatus==0 %} checked {% endif %}> {% lang elearning_exercise_hide = 'Ẩn' %}
                                    <br/>
                                    <input type="radio" id="status" name="status" class="minimal" value="1" {% if not exercise or exercise.getStatus==1 %} checked {% endif %}> {% lang elearning_exercise_active = 'Kích hoạt' %}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>{% lang lesson_category = 'Môn học' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                        {% set height = 240 %}
                        {% set categoryPrefix = 'exercises_' %}
                        {% set categories = subjects %}
                        {% set data = exercise %}
                        {% include 'Category/checklist.tpl' %}
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="content">{% lang elearning_content = 'Nội dung' %}</label>
                        <textarea rows="3" class="form-control vcms-rte" id="content" name="content" placeholder="">{{ exercise.getContent }}</textarea>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    {% if SETTING.s('exercise_show_image', 1) %}
                        {% include 'File/data.tpl' %}
                    {% endif %}
                </div>
            </div>
        </div><!-- /.box-body -->
    </div><!-- /.box -->
    </form>
</div>
{% endblock %}
{% block custom_js %}
{% include 'Elearning/form.js.tpl' %}
{% endblock %}
