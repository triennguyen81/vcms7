{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/timepicker/bootstrap-timepicker.min.css">
<style>
.date-picker.dropdown-menu {
	z-index: 10002 !important;
}

.student-class-limit.expired .input-group { border: 1px solid red; }
.student-class-limit.expired .input-group-addon { color: red; }
.student-class-limit .input-group-addon .fa::before { content: '\f251'; }
.student-class-limit.expired .input-group-addon .fa::before { content: '\f253'; }
</style>
{% endblock %}
{% block header %}
    {% lang class_header = 'Quản lý lớp học' %}
{% endblock %}
{% block body %}
<div class="col-md-12">
    <!-- Default box -->
    <form id="frm-class" name="frm" role="form" action="{{ MODULE_URL }}saveclass{{ class.getId?'/'~class.getId:'' }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}" method="post" enctype="multipart/form-data">
    <div class="box box-info">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not class.getId %}{% lang elearning_create_class_title = 'Tạo Lớp học mới' %}
                {% else %}{% lang elearning_edit_class_title = 'Chỉnh sửa Lớp học: ' %} <b>{{ class.getTitle }}</b>{% endif %}
            </h3>
            <div id="sticker" class="pull-right">
                <div class="pull-right btn-group">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</button>
                    <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL }}classes{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}'"><i class="fa fa-reply"></i> {% lang global_cancel = 'Bỏ qua' %}</button>
                </div>
            </div>
        </div><!-- .box-header -->
        <div class="box-body">

             <div class="nav-tabs-custom">
                <ul class="nav nav-tabs">
					<li class="active"><a id="tab-class-info" href="#class-info" data-toggle="tab">{% lang elearning_class_tab_detail = 'Nội dung chính' %}</a> </li>
                    <li><a id="tab-class-teacher" href="#class-teacher" data-toggle="tab">{% lang elearning_class_tab_teacher = 'Giáo viên' %}</a> </li>
					<li><a id="tab-class-lesion" href="#class-lession" data-toggle="tab">{% lang elearning_class_tab_lession = 'Bài giảng' %}</a> </li>
					<li><a id="tab-class-exercises" href="#class-exercises" data-toggle="tab">{% lang elearning_class_tab_exercises = 'Bài tập' %}</a> </li>
					<li><a id="tab-class-user" href="#class-user" data-toggle="tab">{% lang elearning_class_tab_user = 'Học viên' %}</a></li>
                </ul>
                <div class="tab-content">
                    {% include 'Elearning/class.tab.info.tpl' %}
                    {% include 'Elearning/class.tab.teacher.tpl' %}
                    {% include 'Elearning/class.tab.user.tpl' %}
                    {% include 'Elearning/class.tab.lesson.tpl' %}
                    {% include 'Elearning/class.tab.exercise.tpl' %}
                </div>
            </div>


        </div><!-- /.box-body -->
    </div><!-- /.box -->
    </form>
</div>
{% endblock %}
{% block custom_js %}
{% include 'Elearning/class.form.js.tpl' %}
{% include 'partials/ajax.modal.tpl' %}
{% endblock %}
