{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t(REQUEST.vs(0) ~ '_index_header',"Quản lý câu hỏi") }} {% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="box box-info">
        <div class="box-header with-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{{ LANG.t(REQUEST.vs(0) ~ 'answer_title_header',"Danh sách câu trả lời") }}</h3>
            
        </div><!-- .box-header -->
        <div class="box-body table-responsive no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th>{% lang global_name = 'Tên' %}</th>
                    <th>{% lang global_email = 'Email' %}</th>
                    <th>{% lang global_phone = '' %}</th>
                    <th>{% lang question_title = 'Câu hỏi' %}</th>
                    <th>{% lang question_answer = 'Trả lời' %}</th>
                    <th>{% lang global_date = 'Ngày nhận' %}</th>
                    <th>{% lang global_view = 'Xem' %}</th>
                    <th style="width: 40px">{% lang global_delete = 'Xoá' %}</th>
                </tr>
                {% for item in items %}
                    <tr>
                        <td>{{ item.getName }}</td>
                        <td>{{ item.getEmail }}</td>
                        <td>{{ item.getPhone }}</td>
                        <td>{{ item.getTitle }}</td>
                        <td>{{ item.getContent }}</td>
                        <td>{{ item.getCreatedAt|date('d/m/Y') }}</td>
                        <td><a href="{{ MODULE_URL }}answerdetail/{{ item.getId }}"><i class="fa-2x fa fa-eye">&nbsp;</i></a></td>
                    <td><a href="{{ MODULE_URL }}deleteanswer/{{ item.getId }}"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                    </tr>
                {% endfor %}
            </table>
        </div><!-- .box-body -->
        <div class="box-footer">
            
            {% include 'partials/paging.tpl' %}
        </div><!-- .box-footer -->
    </div><!-- .box -->
</div>
{% include "Formquestion/view.tpl" %}
{% endblock %}
{% block custom_js %}

{% include 'partials/modal.confirm.tpl' %}

{% if view %}
<script>
$('#frm-project').modal('show');
</script>
{% endif %}
<script>
    $( "#edit_info" ).click(function() {
       $('#frm-booking').modal('show');
    });
</script>
{% endblock custom_js %}
