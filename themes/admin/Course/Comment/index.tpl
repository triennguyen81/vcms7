{% extends 'layout.tpl' %}

{% block header %}
{% lang course_announcement_comment_index_header = 'Bình luận' %}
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
    <form action="{{ MODULE_URL }}MultiUpdateComment/{{ announcement.getId }}" method="post" id="form_multi_update_comment">
        <div class="box">
            <div class="box-header">
                <i class="fa fa-bars text-light-blue"></i>
                <h3 class="box-title">{{ LANG.t(REQUEST.vs(0) ~ '_comment_list', 'Danh sách bình luận của thông báo: ') }} {{ announcement.getTitle }}</h3>            
            </div>
            <!-- /.box-header -->
            <div class="box-body table-responsive no-padding">
                <table id="treetable" class="table table-responsive table-hover table-striped">
                    <tr>
                        {% if ADMIN.hasPermission('course/changeorder') or ADMIN.hasPermission('course/deleteComment') %}
                        {% if SETTING.s('course_announcement_comment_id_button', 1) %}
                        <th style="width:20px"><input id="chkAllComments" name="chkAll" class="minimal" type="checkbox"></th>
                        {% endif %}
                        {% endif %}
                        <th style="width:50px;">ID</th>
                        <th style="width:200px;">{% lang courses_announcement_comments_content = "Nội dung" %}</th>
                        <th style="width:80px">{% lang courses_announcement_comments_author_id = 'Tác giả' %}</th>                                           
                        {% hasperm 'course/changeorder' %}
                        
                        {% endperm %}
                        {% if SETTING.s('course_announcement_comment_status_button', 1) %}
                        {% hasperm 'course/changestatus' %}
                        <th style="width:80px"><hasperm>{% lang global_status = 'Trạng thái' %}</hasperm></th>
                        {% endperm %}
                        {% endif %}
                     <!-- {% if SETTING.s('course_announcement_comment_edit_button', 1) %}
                    {% hasperm 'course/editComment' %}
                        <th style="width:40px"><hasperm>{% lang global_edit = 'Sửa' %}</hasperm></th>
                    {% endperm %}
                    {% endif %} -->
                    {% if SETTING.s('course_announcement_comment_delete_button', 1) %}
                    {% hasperm 'course/deleteComment' %}
                    <th style="width:40px"><hasperm>{% lang global_delete = 'Xoá' %}</hasperm></th>
                    {% endperm %}
                    {% endif %}
                </tr>
                {% for key, row in listComment %}
                <tr>
                    {% if ADMIN.hasPermission('course/changeorder') or ADMIN.hasPermission('course/deleteComment') %}
                    {% if SETTING.s('course_announcement_comment_id_button', 1) %}
                    <td>
                        <input name="chkId[]" class="minimal chkComment" type="checkbox" value="{{ row.getId }}">
                    </td>
                    {% endif %}
                    {% endif %}
                    <td>{{ row.getId }}</td>
                    <td>{{ row.getContent | raw }}</td>
                    <td>
                        {% for admin in listAdmin %}
                        {{ admin.getId == row.getAuthorId ? admin.getFirstName ~ ' ' ~ admin.getLastName }}
                    {% endfor %}</td>                       
                    {% if SETTING.s('comment_status_button', 1) %}
                    {% hasperm 'course/changeorder' %}
                    <td id="td-{{ row.getId }}">
                        <hasperm>
                            <a class="vs-status" data-extend="announcementComment" data-id="{{ row.getId }}" data-status={{ row.getStatus?'true':'false' }} href="#" title="{% if row.getStatus %}{% lang global_btn_status_enable = "Trạng thái đang được bật, bấm vào đây để TẮT" %}{% else %}{% lang global_btn_status_disable = "Trạng thái đang được tắt, bấm vào đây để BẬT" %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ row.getStatus?'on':'off' }}"></i></a>
                        </hasperm>
                    </td>
                    {% endperm %}
                    {% endif %}
                    {% if SETTING.s('course_delete_button', 1) %}
                    {% hasperm 'nolock' 'course/deleteComment' %}
                    <td><a data-url="{{ MODULE_URL }}deleteComment/{{ row.getId }}" data-title="{{ row.getContent }}" data-toggle="modal" data-target="#modal-confirm" href="#"<i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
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
                    {% hasperm 'nolock' 'course/deleteComment' %}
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
            $vsAdmin.initCheckAll('#form_multi_update_comment', '#chkAllComments', '.chkComment');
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