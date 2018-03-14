{% extends 'layout.tpl' %}

{% block header %}
{% lang course_announcement_index_header = 'Thông báo' %}
{% endblock %}

{% block body %}
<!--
* File install không có trạng thái, status
* Không thực hiện được cập nhật dữ liệu
-->
<div class="col-md-12">
    <div class="box box-info">
        <div class="box-header">
            <form action="{{ MODULE_URL }}search" method="post">
                <div class="col-md-2">
                    <input name="keyword" type="text" class="form-control" placeholder="{% lang noedit email_search_title_placeholder = 'Nhập vào từ khóa tìm kiếm' %}" value="{{ REQUEST.get('keyword') }}" />
                </div>
                <div class="col-md-10">
                    <button type="submit" class="btn btn-primary btn-search">{% lang email_search_button = 'Tìm kiếm' %}</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="col-md-12">
    <form action="{{ MODULE_URL }}MultiUpdate/Announcement&return=course/announcement/{{ course.getId }}" method="post" id="form_multi_update_announcements">
        <div class="box">
            <div class="box-header">
                <i class="fa fa-bars text-light-blue"></i>
                <h3 class="box-title">{{ LANG.t(REQUEST.vs(0) ~ '_announcement_list', 'Danh sách thông báo của khóa học: ') }} {{ course.getTitle }}</h3> 
                <div class="pull-right">
                    {% hasperm 'course/addAnnouncement' %}
                    <hasperm>
                        <a href="{{ MODULE_URL }}addAnnouncement/{{ course.getId }}" class="btn btn-primary"><i class="fa fa-plus"></i> {% lang course_announcement_btn_add = "Thêm thông báo mới" %}</a>
                    </hasperm>
                    {% endperm %}
                </div>           
            </div>
            <!-- /.box-header -->
            <div class="box-body table-responsive no-padding">
                <table id="treetable" class="table table-responsive table-hover table-striped">
                    <tr>
                        {% if ADMIN.hasPermission('course/changeorder') or ADMIN.hasPermission('course/deleteAnnouncement') %}
                        {% if SETTING.s('course_announcement_id_button', 1) %}
                        <th style="width:20px"><input id="chkAllAnnouncements" name="chkAll" class="minimal" type="checkbox"></th>
                        {% endif %}
                        {% endif %}
                        <th style="width:50px;">ID</th>
                        <th style="width:100px">{% lang course_announcement_title = "Tiêu đề" %}</th>
                        <th style="width:200px;">{% lang course_announcement_content = "Nội dung" %}</th>
                        <th style="width:80px">{% lang course_announcement_author_id = 'Người đăng' %}</th>         
                        <th style="width:100px">{% lang course_updated_at = 'Lần cập nhật cuối' %}</th>
                        <th style="width:100px">{% lang course_announcement_comment = 'Xem bình luận' %}</th>                                  
                        {% hasperm 'course/changeorder' %}
                        
                        {% endperm %}
                        {% if SETTING.s('course_announcement_status_button', 1) %}
                        {% hasperm 'course/changestatus' %}
                        <th style="width:80px"><hasperm>{% lang global_status = 'Trạng thái' %}</hasperm></th>
                        {% endperm %}
                        {% endif %}
                     {% if SETTING.s('course_announcement_comment_edit_button', 1) %}
                    {% hasperm 'course/editComment' %}
                        <th style="width:40px"><hasperm>{% lang global_edit = 'Sửa' %}</hasperm></th>
                    {% endperm %}
                    {% endif %}
                    {% if SETTING.s('course_announcement_comment_delete_button', 1) %}
                    {% hasperm 'course/deleteComment' %}
                    <th style="width:40px"><hasperm>{% lang global_delete = 'Xoá' %}</hasperm></th>
                    {% endperm %}
                    {% endif %}
                </tr>
                {% for key, row in list %}
                <tr>
                    {% if ADMIN.hasPermission('course/changeorder') or ADMIN.hasPermission('course/deleteComment') %}
                    {% if SETTING.s('course_announcement_comment_id_button', 1) %}
                    <td>
                        <input name="chkId[]" class="minimal chkCourse" type="checkbox" value="{{ row.getId }}">
                    </td>
                    {% endif %}
                    {% endif %}
                    <td>{{ row.getId }}</td>
                    <td><a href="#" data-name="title" class="editable-text" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getTitle }}" data-url="{{ MODULE_URL }}updateField" href="javascript:;">{{ row.getTitle }}</a></td>
                    <td>{{ row.getContent | raw }}</td>
                    <td>{% for admin in listAdmin %}
                        {{ admin.getId == row.getAuthorId ? admin.getFirstName ~ ' ' ~ admin.getLastName }} 
                    {% endfor %}</td>
                    <td>{{ row.getUpdatedAt}}</td>
                    <td><a href="{{ MODULE_URL }}comment/{{ row.getId }}"><i class="fa fa-2x fa-comments">&nbsp;</i></a></td>                
                    {% if SETTING.s('announcement_status_button', 1) %}
                    {% hasperm 'course/changeorder' %}
                    <td id="td-{{ row.getId }}">
                        <hasperm>
                            <a class="vs-status" data-extend="announcement" data-id="{{ row.getId }}" data-status={{ row.getStatus?'true':'false' }} href="#" title="{% if row.getStatus %}{% lang global_btn_status_enable = "Trạng thái đang được bật, bấm vào đây để TẮT" %}{% else %}{% lang global_btn_status_disable = "Trạng thái đang được tắt, bấm vào đây để BẬT" %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ row.getStatus?'on':'off' }}"></i></a>
                        </hasperm>
                    </td>
                    {% endperm %}
                    {% endif %}
                         {% if SETTING.s('course_edit_button', 1) %}
                        {% hasperm 'nolock' 'course/editConment' %}
                            <td><a href="{{ MODULE_URL }}editAnnouncement/{{ row.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                        {% endperm %}
                        {% endif %}
                        {% if SETTING.s('announcement_delete_button', 1) %}
                        {% hasperm 'nolock' 'course/deleteComent' %}
                        <td><a data-url="{{ MODULE_URL }}delete/announcement/{{ row.getId }}" data-extend="announcement" data-title="{{ row.getTitle }}" data-toggle="modal" data-target="#modal-confirm" href="#"<i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                        {% endperm %}
                        {% endif %}
                    </tr>
                    {% endfor %}
                </table>
            </div>
            <!-- /.box-body -->
            {% if SETTING.s('course_sort_button', 1) %}
            <div class="box-footer">
                <div class="btn-group">
               <!--  {% hasperm 'nolock' 'course/changeorder' %}
                    <button name="action_multi_change_order" class="btn btn-info" type="submit" value="1" title="{% lang noedit global_btn_order_title = 'Cập nhật thứ tự' %}"><i class="fa fa-sort-numeric-asc"></i> {% lang global_btn_order = 'Sắp xếp' %}</button>
                    {% endperm %} -->
                    {% hasperm 'nolock' 'course/delete' %}
                    <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i> {% lang global_btn_delete = 'Xóa' %}</button>
                    {% endperm %}
                </div>
                {% include 'partials/paging.tpl' %}
            </div>
            {% endif %}
        </div>
        <!-- /.box -->
    </form>
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/rte.tpl' %}
{% include 'File/Input/container.js.tpl' %}
{% include 'partials/confirm.tpl' %}
{% include 'partials/editable.tpl' %}
{% include 'partials/stick_button_save.js.tpl' %}
{% if not edit %}
{% include 'partials/slug.tpl' %}
{% endif %}
<script type="text/javascript">
    jQuery(function ($) {
        $(document).ready(function() {
            $vsAdmin.initCheckAll('#form_multi_update_announcements', '#chkAllAnnouncements', '.chkCourse');
        });
    });
</script>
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
{% endblock custom_js %}