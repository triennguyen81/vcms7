{% extends 'layout.tpl' %}

{% block header %}
    {% lang course_index_header = 'Quản lý khoá học' %}
    {% lang question_header = 'Quản lý câu hỏi' %}
{% endblock %}

{% block body %}
<div class="col-md-12">
    <div class="box box-info">
        <div class="box-header">
            <form action="{{ MODULE_URL }}search" method="post">
                <div class="col-md-2">
                    <input autocomple="off" name="keyword" type="text" class="form-control" placeholder="{% lang noedit course_search_title_placeholder = 'Nhập vào từ khóa tìm kiếm' %}" value="{{ REQUEST.get('keyword') }}" />
                </div>
                <div class="col-md-10">
                    <button type="submit" class="btn btn-primary btn-search">{% lang course_question_search_button = 'Tìm kiếm' %}</button>
                </div>

            </form>

        </div>
    </div>
</div>

<div class="col-md-12">
    <form action="{{ MODULE_URL }}MultiUpdate/Answer&return=course/manage/{{question.getId}}/answers" method="post" id="form_multi_update_answers">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang course_answers_list = 'Danh sách câu trả lời: ' %}  </h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <table id="treetable" class="table table-responsive table-hover table-striped">
                <tr>
                    <th style="width:20px"><input id="chkAllCourses" name="chkAll" class="minimal" type="checkbox"></th>
                    <th style="width:50px;">ID</th>
                     <th style="width:250px">{% lang course_answers_content = 'Nội dung' %}</th>
                    <th style="width:250px">{% lang course_answers_author_id = 'Người trả lời' %}</th>
                    <th style="width:250px">{% lang course_answers_question_id = 'Nội dung câu hỏi' %} </th>
                    <th style="width:80px">{% lang global_status = 'Trạng thái' %}</th>
                    <th style="width:40px">{% lang global_delete = 'Xoá' %}</th>
                </tr>
                {% for key, answer in answers %}
                    <tr>
                        <td>
                            <input name="chkId[]" class="minimal chkCourse" type="checkbox" value="{{ answer.getId }}">
                        </td>
                        <td>{{ answer.getId }}</td>
                        <td>{{answer.getContent | raw}}</td>
                        <td>{{answer.getAuthorId}}</td>
                        <td>{{ question.getContent | raw }} </td>
                        <td id="td-{{ answer.getId }}">
                            <a class="vs-status" data-id="{{ answer.getId }}" data-status={{ answer.getStatus?'true':'false' }} data-extend="answer" href="#" title="{% if answer.getStatus %}{% lang global_btn_status_enable = "Trạng thái đang được bật, bấm vào đây để TẮT" %}{% else %}{% lang global_btn_status_disable = "Trạng thái đang được tắt, bấm vào đây để BẬT" %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ answer.getStatus?'on':'off' }}"></i></a>
                        </td>
                        <td><a data-url="{{ MODULE_URL }}delete/Answer/{{ answer.getId }}" data-title="{{ answer.getTitle }}" data-toggle="modal" data-target="#modal-confirm" href="#"<i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                    </tr>
                {% endfor %}
            </table>
        </div>
        <!-- /.box-body -->
        <div class="box-footer">
            <div class="btn-group">
                <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i> {% lang global_btn_delete = 'Xóa' %}</button>
            </div>
            {% include 'partials/paging.tpl' %}
        </div>
    </div>
    <!-- /.box -->
    </form>
    </div>
{% endblock %}

{% block custom_js %}
{% include 'partials/confirm.tpl' %}
{% include 'partials/editable.tpl' %}
<script type="text/javascript">
jQuery(function ($) {
    $(document).ready(function() {
        $vsAdmin.initCheckAll('#form_multi_update_courses', '#chkAllCourses', '.chkCourse');
    });
});
</script>
{% endblock custom_js %}
