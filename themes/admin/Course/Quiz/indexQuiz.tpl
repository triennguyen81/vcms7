{% extends 'layout.tpl' %}

{% block header %}
    {% lang Quiz_index_header = 'Quản lý Câu trăc nghiệm ' %}
    <span style="color:darkred; text-transform: uppercase;">{{': ' ~ lecture.getTitle }}</span>
{% endblock %}

{% block body %}
<div class="col-md-12">
    <div class="box box-info">
        <div class="box-header">
            <div class="pull-right">
                <a href="{{ MODULE_URL }}addQuizQuestion/{{ lecture.getId }}" class="btn btn-primary"><i class="fa fa-plus"></i> {% lang quiz_btn_add = "Thêm câu hỏi" %}</a>
            </div>
        </div>
    </div>
</div>

<div class="col-md-12">
    {% for question in questions %}
    <div class="box">
        <div class="box-header">
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <div class="col-md-10">
               <strong style="color:darkblue;font-size:22px; text-transform:capitalize" >{{ question.getContent}}</strong>
            </div>

            <div class="col-md-2 " style="padding-left:25px; text-align:center;">
               <a href="{{ MODULE_URL }}addQuizAnswer/{{ question.getId }}"><i class="fa fa-3x fa-plus text-green"></i></a>
               <a href="{{ MODULE_URL }}editQuizQuestion/{{ question.getId }}" ><i class="fa-3x fa fa-edit"></i></a>
               <a data-url="{{ MODULE_URL }}delete/QuizQuestion/{{ question.getId }}" data-title="{{ question.getContent }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-3x fa fa-close"></i></a>
            </div>
            <form action="{{ MODULE_URL }}MultiUpdate/{{ question.getId }}" method="post" id="form_multi_update_{{ question.getId }}">
                <table id="treetable" class="table table-responsive table-hover table-striped" style="margin-bottom:50px;">
                   <tr>
                        <th style="width:20px"><input id="chkAllQuestion_{{ question.getId }}" name="chkAll" class="minimal" type="checkbox"></th>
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
                                <input name="chkId[]" class="minimal chkQuestion" type="checkbox" value="{{ question.getId }}">
                            </td>
                            <td>
                                {{ answer.Id }}
                            </td>
                            <td>
                                <a href="#" data-name="content" class="editable-text" data-type="text" data-pk="{{ answer.getId }}" data-value="{{ answer.getContent }}" data-url="{{ MODULE_URL }}updateFieldQuizAnswer" href="javascript:;">{{ answer.getContent}}</a>
                            </td>
                             <td>
                                <a href="#" data-name="explain" class="editable-text" data-type="text" data-pk="{{ answer.getId }}" data-value="{{ answer.getExplain }}" data-url="{{ MODULE_URL }}updateFieldQuizAnswer" href="javascript:;">{{ answer.getExplain | raw }}</a>
                            </td>
                            <td >
                                <div class="checkbox ">
                                    <label>
                                        <input type="radio"  name="result" class="quiz_result minimal" data-id="{{ answer.getId }}"
                                         value="1"{{ (answer.getResult == 1) ? ' checked'}}>
                                    </label>
                                </div>
                            </td>
                            <td style="width:50px"><a href="{{ MODULE_URL }}editQuizAnswer/{{ answer.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>

                            <td style="width:50px"><a data-url="{{ MODULE_URL }}delete/QuizAnswer/{{ answer.getId }}" data-title="{{ answer.getContent }}" data-toggle="modal" data-target="#modal-confirm" href="#"<i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                        </tr>
                    {% endfor %}
                </table>
            </form>
        </div>
        
        <!-- /.box-body -->
        <div class="box-footer">
            <div class="btn-group">
                <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i> {% lang global_btn_delete = 'Xóa' %}</button>
            </div>
            {% include 'partials/paging.tpl' %}
        </div>
        
    </div>
    {% endfor %}
    <!-- /.box -->
</div>
{% endblock %}

{% block custom_js %}
{% include 'partials/confirm.tpl' %}
{% include 'partials/editable.tpl' %}
{% include 'partials/stick_button_save.js.tpl' %}
<script type="text/javascript">
$(document).ready(function() {
    {% for question in questions %}
        $vsAdmin.initCheckAll('#form_multi_update_{{ question.getId }}', '#chkAllQuestion_{{ question.getId }}', '.chkQuestion');
    {% endfor %}

});

$( '.quiz_result' ).on('ifChecked', function () {
    var answerId = $(this).data('id');

        $vsAdmin.post('{{ MODULE_URL }}changeQuizResult', {
            data: {
                id: answerId,
            },
            success: function($response) {
                notie.alert(1, $response.message, 3);
            },
            fail: function($response) {
                notie.alert(3, $response.message, 3);
            }
         })
});
</script>
{% endblock custom_js %}
