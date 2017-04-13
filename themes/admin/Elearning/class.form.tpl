{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/timepicker/bootstrap-timepicker.min.css">
<style type="text/css">
    .sticky-wrapper{
        width: 113px;
    }
</style>
{% endblock %}
{% block header %}
    {% lang class_header = "Quản lý lớp học" %}
{% endblock %}
{% block body %}
<div class="col-md-12">
    <!-- Default box -->
    <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}saveclass{{ class.getId?'/'~class.getId:'' }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}" method="post" enctype="multipart/form-data">
    <div class="box box-info">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not class.getId %}{% lang elearning_create_class_title = "Tạo Lớp học mới" %}
                {% else %}{% lang elearning_edit_class_title = "Chỉnh sửa Lớp học: " %} <b>{{ class.getTitle }}</b>{% endif %}
            </h3>
            <div id="sticker" class="btn-group pull-right">
                <button type="submit" class="btn btn-primary">{% lang global_save = 'Lưu' %}</button>
                <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL~ 'classes' ~ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) }}'">{% lang global_cancel = "Bỏ qua" %}</button>
            </div>
        </div><!-- .box-header -->
        <div class="box-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>{% lang elarning_class_title = "Tiêu đề" %}  <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                        <input name="title" class="form-control" value='{{class.getTitle}}'/>
                    </div>
                    <div class="form-group">
                        <label>{% lang elarning_class_intro = "Mô tả" %}</label>
                        <textarea name="intro" class="form-control">{{class.getIntro}}</textarea>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="row form-group">
                        <div class="col-md-12">
                            <label>{% lang elarning_class_register_time = "Thời hạn đăng ký" %}</label>
                        </div>
                        <div class="col-md-7">
                            <div class="input-group">
                                <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                                <input name="register_date" class="datepicker form-control" value="{{class.getRegisterTime | date('d/m/Y')}}"/>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="input-group bootstrap-timepicker">
                                <div class="input-group-addon"><i class="fa fa-clock-o"></i></div>
                                <input name="register_time" class="timepicker form-control" value="{{class.getRegisterTime | date('H:m')}}"/>
                            </div>
                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col-md-12">
                            <label>{% lang elarning_class_start_time = "Thời gian bắt đầu" %}</label>
                        </div>
                        <div class="col-md-7">
                            <div class="input-group">
                                <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                                <input name="start_date" class="datepicker form-control" value="{{class.getStartTime | date('d/m/Y')}}"/>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="input-group bootstrap-timepicker">
                                <div class="input-group-addon"><i class="fa fa-clock-o"></i></div>
                                <input name="start_time" class="timepicker form-control" value="{{class.getStartTime | date('H:m')}}"/>
                            </div>
                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col-md-12">
                            <label>{% lang elarning_class_end_time = "Thời gian kết thúc" %}</label>
                        </div>
                        <div class="col-md-7">
                            <div class="input-group">
                                <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                                <input name="end_date" class="datepicker form-control" value="{{class.getEndTime | date('d/m/Y')}}"/>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="input-group bootstrap-timepicker">
                                <div class="input-group-addon"><i class="fa fa-clock-o"></i></div>
                                <input name="end_time" class="timepicker form-control" value="{{class.getEndTime | date('H:m')}}"/>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>{% lang elarning_class_duration = "Thời lượng" %}</label>
                        <div class="row">
                            <div class="col-md-4">
                                <input name="duration" type="number" class="form-control" value="{{class.getDuration}}"/>
                            </div>
                            <div class="col-md-8">
                                <select name="duration_type1" class="select2" style="width: 80px;">
                                    <option {% if class.getDurationType1==1 %} selected {% endif %} value="1">Giờ</option>
                                    <option {% if class.getDurationType1==2 %} selected {% endif %} value="2">Tiết</option>
                                    <option {% if class.getDurationType1==3 %} selected {% endif %} value="3">Buổi</option>
                                </select> /
                                <select name="duration_type2" class="select2" style="width: 80px;">
                                    <option {% if class.getDurationType1==1 %} selected {% endif %} value="1">Ngày</option>
                                    <option {% if class.getDurationType1==2 %} selected {% endif %} value="2">Tuần</option>
                                    <option {% if class.getDurationType1==3 %} selected {% endif %} value="3">Tháng</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>{% lang elarning_class_total_duration = "Tổng thời lượng" %}</label>
                        <div class="row">
                            <div class="col-md-4">
                                <input name="total_duration" type="number" class="form-control" value="{{class.getTotalDuration}}"/>
                            </div>
                            <div class="col-md-8">
                                <select name="total_duration_type" class="select2" style="width: 80px;">
                                    <option {% if class.getTotalDurationType==1 %} selected {% endif %} value="1">Ngày</option>
                                    <option {% if class.getTotalDurationType==2 %} selected {% endif %} value="2">Tuần</option>
                                    <option {% if class.getTotalDurationType==3 %} selected {% endif %} value="3">Tháng</option>
                                    <option {% if class.getTotalDurationType==4 %} selected {% endif %} value="4">Năm</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /.box-body -->
    </div><!-- /.box -->
    <div class="box box-danger">
        <div class="box-header with-border">
            <i class="fa fa-edit text-light-blue"></i>
            <h3 class="box-title">{% lang class_teachers = "Giảng viên lớp học" %}  <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></h3>
        </div>
        <div class="box-body">
            {% for teacher in teachers %}
            <div class="col-md-3">
                <input {% if class.hasTeacherId(teacher.getId) %} checked {% endif %}name="teacher_ids[]" type="checkbox" class="minimal" value="{{ teacher.getId }}" /> {{ teacher.getName }}
            </div>
            {% endfor %}
        </div>
    </div>

    <div class="box box-success">
        <div class="box-header with-border">
            <i class="fa fa-edit text-light-blue"></i>
            <h3 class="box-title">{% lang class_user = "Học viên cho lớp học" %}</h3>
            <div class="pull-right">
                <button data-url="{{ MODULE_URL }}listUser&containerUserId=user-list" data-toggle="modal" data-target="#modal-ajax" type="button" class="add-lessons btn btn-info">{% lang class_add_user = "Thêm học viên cho lớp học" %}</button>
            </div>
        </div><!-- .box-header -->
        <div class="box-body">
            <div class="row">
                <div class="col-md-12" id="user-list">
                   {% for key,item in class.students %}
                        <div class="col-md-3 user-item">
                            <input type="hidden" name="user_ids[]" value="{{ item.getId }}" />
                            <input type="hidden" name="ignore_user_ids[]" value="{{ item.getId }}" />    
                            <div class="article-item-border">
                                <div class="row">
                                    <div class="col-md-5">
                                    {% if item.getAvatar %}
                                        <img src="{{ BASE_URL }}uploads/avatar/{{item.getAvatar}}" style="height: 120px;" alt="" class="img-thumbnail img-responsive">                    
                                    {%endif  %}
                                    </div>
                                    <div class="col-md-7">
                                        <div class="row">
                                        <label class="article-item-title"><a href="{{ ROOT_URL }}vsadmin.php?vs=user/edit/{{ item.getId }}" target="_blank" title="{% lang class_user_view_detail="Xem Chi tiết" %}">{{ item.getEmail }}</a><br />
                                        {{ item.getPhone }}<br />
                                        {{ item.getFirstName }}<br />
                                        {{ row.getBirthday|date('d/m/Y') }}
                                        </label>
                                        <div class="pull-right">
                                            <button data-id="{{ item.getId }}" type="button" class="remove-user btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>    
                   {% endfor %}
                </div>
            </div>
        </div><!-- /.box-body -->
    </div><!-- /.box -->

    <div class="box box-success">
        <div class="box-header with-border">
            <i class="fa fa-edit text-light-blue"></i>
            <h3 class="box-title">{% lang class_lessons = "Bài giảng cho lớp học" %}  <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></h3>
            <div class="pull-right">
                <button data-url="{{ MODULE_URL }}selectList&containerId=lesson-list" data-toggle="modal" data-target="#modal-ajax" type="button" class="add-lessons btn btn-info">{% lang class_add_lessons = "Thêm bài giảng cho lớp học" %}</button>
            </div>
        </div><!-- .box-header -->
        <div class="box-body">
            <div class="row">
                <div class="col-md-12" id="lesson-list">
                   {% for key,item in class.lessons %}
                    <div class="col-md-4 article-item">                          
                        <div class="article-item-border">
                            <div class="row">
                                <div class="col-md-5">
                                    <img src="{{ articleImgs[item.getId].getImageThumbUrl(200,150,2) }}" class="img-thumbnail img-responsive" />
                                </div>
                                <div class="col-md-7">
                                    <div class="row">
                                    <label class="article-item-title"><a href="{{ ROOT_URL }}article/detail/{{ item.getId }}" target="_blank" title="{% lang noedit article_view_detail="Xem sản phẩm này ngoài public" %}">{{ item.entity.getTitle }}</a></label>
                                    <div class="pull-right">
                                        <button data-id="{{ item.getId }}" type="button" class="remove-lesson btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                                    </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row" style="margin-bottom: 10px">
                            <div class="col-md-6">
                                <label>Ngày mở: </label>
                                <div class="input-group">
                                    <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                                    <input class="datepicker form-control" type="text" name="start_times[]" value="{{item.getStart  | date('d/m/Y')}}" />                
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label>Ngày đóng: </label>
                                <div class="input-group">
                                    <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                                    <input class="datepicker form-control" type="text" name="end_times[]" value="{{item.getEnd | date('d/m/Y')}}" />
                                </div>
                            </div>
                        </div>
                    </div>
                    {% endfor %}
                </div>
            </div>
        </div><!-- /.box-body -->
    </div><!-- /.box -->

    <div class="box box-success">
        <div class="box-header with-border">
            <i class="fa fa-edit text-light-blue"></i>
            <h3 class="box-title">{% lang class_exercises = "Bài tập cho lớp học" %}</h3>
            <div class="pull-right">
                <button data-url="{{ MODULE_URL }}selectListexercise&containerExerciseId=exercises-list" data-toggle="modal" data-target="#modal-ajax" type="button" class="add-lessons btn btn-info">{% lang class_add_exercises = "Thêm bài tập cho lớp học" %}</button>
            </div>
        </div><!-- .box-header -->
        <div class="box-body">
            <div class="row">
                <div class="col-md-12" id="exercises-list">
                   {% for key,item in class.exercises %}
                      <div class="col-md-3 exercises-item">
                            <input type="hidden" name="exercise_ids[]" value="{{ item.getId }}" />
                            <div class="article-item-border">
                                <div class="row">
                                    <div class="col-md-5">
                                        <img src="{{ articleImgs[item.getId].getImageThumbUrl(200,150,2) }}" class="img-thumbnail img-responsive" />
                                    </div>
                                    <div class="col-md-7">
                                        <div class="row">
                                        <label class="article-item-title"><a href="{{ ROOT_URL }}vsadmin.php?vs=elearning/editexercises/{{ item.getId }}" target="_blank" title="{% lang noedit article_view_detail="Xem sản phẩm này ngoài public" %}">{{ item.getTitle }}</a></label>
                                        <div class="pull-right">
                                            <button data-id="{{ item.getId }}" data-type='class' type="button" class=" btn btn-xs btn-danger remove-exercises"><i class="fa fa-trash"></i></button>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row" style="margin-bottom: 10px">
                                <div class="col-md-12">
                                    <label>Ngày đóng: </label>
                                    <div class="input-group">
                                        <div class="input-group-addon remove-exercise"><i class="fa fa-calendar"></i></div>
                                        <input class="datepicker form-control" type="text" name="end_times_exercise[]" value="{{item.getEnd  | date('d/m/Y')}}" />                
                                    </div>
                                </div>        
                            </div>
                        </div>      
                   {% endfor %}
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
