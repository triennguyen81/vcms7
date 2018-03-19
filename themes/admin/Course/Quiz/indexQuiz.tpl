{% extends 'layout.tpl' %}

{% block header %}
    {% lang Quiz_index_header = 'Quản lý Câu trăc nghiệm ' %}
{% endblock %}

{% block body %}
<div class="col-md-12">
    <div class="box box-info">
        <div class="box-header">
            <form action="{{ MODULE_URL }}search" method="post">
                <div class="col-md-2">
                    <input name="keyword" type="text" class="form-control" placeholder="{% lang noedit quiz_search_title_placeholder = 'Nhập vào từ khóa tìm kiếm' %}" value="{{ REQUEST.get('keyword') }}" />
                </div>
                <div class="col-md-10">
                    <button type="submit" class="btn btn-primary btn-search">{% lang quiz_search_button = 'Tìm kiếm' %}</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="col-md-12">
    <form action="{{ MODULE_URL }}MultiUpdate" method="post" id="form_multi_update_courses">
    <div class="box">
        
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang quiz_list = 'Bài tập trắc nghiệm: ' %}<span style="color:darkblue; text-transform: uppercase;">{{' ' ~ lecture.getTitle }}</span></h3>
            <div class="pull-right">
                <a href="{{ MODULE_URL }}addQuizQuestion/{{ lecture.getId }}" class="btn btn-primary"><i class="fa fa-plus"></i> {% lang quiz_btn_add = "Thêm câu hỏi" %}</a>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            {% for question in questions %}
            <div class="col-md-9 ">
                <strong style="color:darkblue; text-transform: uppercase;">{{ question.getContent }}</strong>
            </div>

            <div class="col-md-1 " style="padding-left:25px; text-align:center;">
               <a href="{{ MODULE_URL }}addQuizAnswer/{{ question.getId }}"><i class="fa fa-2x fa-plus text-green"></i></a>
            </div>
            <div class="col-md-1" style="padding-left:40px; text-align:center;">
                <a href="{{ MODULE_URL }}editQuizQuestion/{{ question.getId }}" ><i class="fa-2x fa fa-edit"></i></a>
            </div>
            <div class="col-md-1" style="padding-left:40px; text-align:center;">
                <a data-url="{{ MODULE_URL }}delete/{{ question.getQuestionId }}" data-title="{{ question.getTitle }}" href="#"><i class="text-red fa-2x fa fa-close"></i></a>
            </div>

                <table id="treetable" class="table table-responsive table-hover table-striped" style="margin-bottom:50px;">
                   <tr>
                        <th style="width:20px"><input id="chkAllCourses" name="chkAll" class="minimal" type="checkbox"></th>
                        <th style="width:50px;">ID</th>
                        <th style="min-width:250px">{% lang quiz_answer = "Câu trã lời" %} </th>
                        <th>{% lang quiz_explain = "Giải thích" %}</th>
                        <th style="width:150px">{% lang quiz_result = "Kết quả" %}</th>
                        <th style="width:100px">{% lang quiz_edit = "Chỉnh sửa" %}</th>
                        <th style="width:50px">{% lang quiz_delete = "Xoá" %}</th>
                    </tr>
                    {% for answer in question.getAnswers %}
                        <tr>
                            <td>
                                <input name="chkId[]" class="minimal chkCourse" type="checkbox" value="{{ question.getId }}">
                            </td>
                            <td>
                                {{ answer.Id }}
                            </td>
                            <td>
                                <a href="#" data-name="content" class="editable-text" data-type="text" data-pk="{{ answer.getId }}" data-value="{{ answer.getContent }}" data-url="{{ MODULE_URL }}updateFieldQuizAnswer" href="javascript:;">{{ answer.getContent}}</a>
                            </td>
                             <td>
                                {{ answer.getExplain }}
                            </td>
                            <td >
                                <div class="checkbox">
                                    <label>
                                        <input type="radio" name="result" class="minimal" value="{{ result }}"{{ (answer.getResult == 1) and (answer.getQuestionId == question.getId) ? ' checked' }}>
                                    </label>
                                </div>
                            </td>
                            <td style="width:50px"><a href="{{ MODULE_URL }}editQuizAnswer/{{ answer.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>

                            <td style="width:50px"><a data-url="{{ MODULE_URL }}delete/QuizQuestion/{{ question.getId }}" data-title="{{ question.getContent }}" data-toggle="modal" data-target="#modal-confirm" href="#"<i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                        </tr>
                    {% endfor %}
                </table>
            {% endfor %}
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
{% include 'partials/stick_button_save.js.tpl' %}
<script type="text/javascript">
$(document).ready(function() {
    $vsAdmin.initCheckAll('#form_multi_update_courses', '#chkAllCourses', '.chkCourse');

        $('.quiz_result').change(function() {
            var answerId = $(this).data('id');
            var results = $(this).val();

            $vsAdmin.post('{{ MODULE_URL }}changeResult', {
                data: {
                    id: answerId,
                    result: results
                },
                success: function($response) {
                    notie.alert(1, $response.message, 3);
                },
                fail: function($response) {
                    notie.alert(3, $response.message, 3);
                }
             })
        });

});
</script>
{% endblock custom_js %}
