{% extends "layout.tpl" %}
{% block header %}
<!-- {% lang announcement_header = 'Quản lý thông báo' %} -->
{% lang course_announcement_index_header = 'Thông báo' %}
{% endblock %}
{% block body %}
<div class="col-md-12">
    <hasperm>
        <form id="frm-course-announcement" name="frm" role="form" action="{{ MODULE_URL }}saveAnnouncement/{{ courseAnnouncement.getId }}" method="post" enctype="multipart/form-data">
            <div class="box">
                <div class="box-header with-border">                    
                    {% if not courseAnnouncement.getId %}
                    <i class="fa fa-plus-circle text-light-blue"></i>
                    {% else %}
                    <i class="fa fa-edit text-light-blue"></i>
                    {% endif %}
                    <h3 class="box-title">
                        {% if not courseAnnouncement.getId %}
                        {% lang course_announcement_create_title = 'Tạo thông báo mới' %}
                        {% else %}
                        {% lang course_announcement_edit_title = 'Chỉnh sửa thông báo: ' %} <b>{{ courseAnnouncement.getTitle }}</b>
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
                        <div class="col-md-12 form-group">
                            <label for="course_announcements_title">{% lang course_announcement_title = 'Tiêu đề' %} <small class="label bg-red">{% lang course_announcement_required = 'Bắt buộc' %}</small></label>
                            <input type="text" class="form-control inputSlug" id="course_announcement_title" name="title" placeholder="" value="{{ courseAnnouncement.getTitle }}" >
                        </div>
                        <div class="col-md-12 form-group">
                            <label for="course_announcement_content">{% lang course_announcement_content = 'Nội dung' %} </label>
                            <textarea rows="3" class="form-control vcms-rte" id="course_announcement_content" name="content">{{ courseAnnouncement.getContent }}</textarea>                                    
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="course_announcement_author_id">{% lang course_announcement_author_id = 'Người đăng' %} </label>
                            <div class="input-group">
                                <select name="author_id" class="form-control" id="course_announcement_author_id">
                                    <option value=" 
                                        {% if not courseAnnouncement.getId %}
                                        {{ ADMIN.getId }}
                                        {% else %}
                                        {{ admin.getId }}
                                        {% endif %}
                                    ">{% if not courseAnnouncement.getId %}
                                        {{ ADMIN.getFirstName }}
                                        {% else %}
                                        {{ admin.getLastName }}
                                    {% endif %}</option>
                                </select>                                
                            </div>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="course_announcement_course_id">{% lang course_announcement_course_id = 'Khóa học' %} </label>
                            <div class="input-group">
                                <select name="course_id" class="form-control" id="course_announcement_course_id">
                                    <option value="{{ course.getId }}">{{ course.getTitle }}</option>
                                </select>                                
                            </div>                                 
                        </div>                       
                        
                        {% if ADMIN.isRoot %}
                        <div class="col-md-4 form-group">
                            <label for="banners_key">{% lang courses_key = 'Khoá' %}</label>
                            <input type="text" class="form-control" id="banners_key" name="key" value="{{ banner.getKey }}">
                            <p class="help-block">{% lang courses_key_help = "Lưu ý: Tính năng này chỉ dành cho Root Admin của VCMS để thiết kế thuộc tính." %}
                            </div>
                            {% endif %}
                            <div class="col-md-4 form-group">
                                <label>{% lang global_status = "Trạng thái" %}</label>
                                <div class="radio">
                                    <label class="no-padding">
                                        <input type="radio" name="status" value="1" {{ courseAnnouncement.getStatus == 1 ? 'checked="checked"' }} class="minimal" /> {% lang global_enable = "Kích hoạt" %}
                                    </label>
                                </div>
                                <div class="radio">
                                    <label class="no-padding">
                                        <input type="radio" name="status" value="0" {{ courseAnnouncement.getStatus == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_disable = "Vô hiệu hóa" %}
                                    </label>
                                </div>
                            </div>
                        </div>                                             
                        <div class="box-footer"></div><!-- /.box-footer -->
                    </div><!-- /.box -->
                </form>
            </hasperm>
        </div>

        {% endblock %}
        {% block custom_js %}
        {% include 'File/Input/container.js.tpl' %}
        {% include 'partials/rte.tpl' %}
        {% include 'partials/date.picker.tpl' %}
        {% include 'partials/stick_button_save.js.tpl' %}
        <script type="text/javascript">
            // $('#list_files_banner').on('select','.image-autosave',function(){
            //     updateTime($(this));
            // });
            // $('#list_files_banner').on('change','.image-autosave',function(){
            //     if($(this).val().length < 1) {
            //         updateTime($(this));
            //     }
            // });
            function updateTime($obj) {
                var $url = "{{ MODULE_URL }}updatetime";
                var $id = $obj.data('id');
                var $field = $obj.data('field');
                var $value = $obj.val();
                $.post($url,{ id: $id, field: $field, value: $value })
                .done(function(result) {
                    if(result.status == true)
                        $obj.parent().addClass('has-feedback has-success');
                    else {
                        $obj.addClass('has-feedback has-error');
                        notie.alert(3, result.status, 3);
                    }
                })
                .fail(function( jqXHR, textStatus ) {
                    notie.alert(3, "Request failed: " + textStatus, 3);
                });
            }
        </script>
        
{% endblock %}
