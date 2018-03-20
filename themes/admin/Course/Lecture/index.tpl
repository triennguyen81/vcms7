{% extends 'layout.tpl' %}
{% block header %}
    {{ LANG.t(REQUEST.vs(0) ~ '_index_header',"Lecture") }}
{% endblock %}

{% block body %}

<div class="col-md-12">
    <form action="{{ MODULE_URL }}MultiUpdate" method="post" id="form_multi_update_courses">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{{ LANG.t(REQUEST.vs(0) ~ '_list', 'Danh sách Bài học') }}</h3>
            <div class="pull-right">  
                    <a href="{{ MODULE_URL }}addlecture" class="btn btn-primary"><i class="fa fa-plus"></i> {% lang lecture_btn_add = "Thêm Bài Học Mới  " %}</a>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <table id="treetable" class="table table-responsive table-hover table-striped">
                <tr>
                    <th style="width:20px"><input id="chkAllCourses" name="chkAll" class="minimal" type="checkbox"></th>
                    <th style="width:50px;">ID</th>
                    <th style="width:150px;">{% lang lecture_title = "Tiêu đề" %}</th>
                    <th style="width:100px;">{% lang lecture_introduce = "GIỚI THIỆU" %}</th>
                    <th style="width:100px;">{% lang lecture_description = "MÔ TẢ" %}</th>
                    <th style="width:80px">Tác Vụ</th>
                    <th style="width:80px">{% lang global_status = 'Trạng thái' %}</th>
                    <th style="width:40px">{% lang global_edit = 'Sửa' %}</th>
                    <th style="width:40px">{% lang global_delete = 'Xoá' %}</th>
                </tr>
                {% for key, row in listlecture %}
                    <tr>
                                <td>
                                    <input name="chkId[]" class="minimal chkcourse" type="checkbox" value="{{ row.getId }}">
                                </td>
                        <td>{{ row.getId }}</td> {#ID Bài học#} 
                        <td>
                            <a href="#" data-name="introduce" class="editable-text" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getIntroduce }}" data-url="{{ MODULE_URL }}updateField" href="javascript:;">{{ row.getTitle }}</a>
                        </td> {#Tiêu đề#}
                        <td>
                            <a href="#" data-name="introduce" class="editable-text" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getIntroduce }}" data-url="{{ MODULE_URL }}updateField" href="javascript:;">{{ row.getIntroduce }}</a>
                        </td>
                         <td>
                            <a href="#" data-name="description" class="editable-text" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getDescription }}" data-url="{{ MODULE_URL }}updateField" href="javascript:;">{{ row.getDescription }}</a>
                         </td>
                         <td>
                                <a href="{{ MODULE_URL }}document/{{row.getId}}"><i class="fa fa-file">&nbsp;</i></a>
                                <a href="{{ MODULE_URL }}quiz/{{ row.getId }}"><i class="fa fa-question-circle">&nbsp;</i></a>
                                <a href="{{ MODULE_URL }}article/{{ row.getId }}"><i class="fa fa-book">&nbsp;</i></a>
                         </td>
                            <td id="td-{{ row.getId }}">
                                    <a class="vs-status" data-id="{{ row.getId }}" data-status={{ row.getStatus?'true':'false' }} href="#" title="{% if row.getStatus %}{% lang global_btn_status_enable = "Trạng thái đang được bật, bấm vào đây để TẮT" %}{% else %}{% lang global_btn_status_disable = "Trạng thái đang được tắt, bấm vào đây để BẬT" %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ row.getStatus?'on':'off' }}"></i></a>    
                            </td>
                            <td>
                                <a href="{{ MODULE_URL }}editlecture/{{ row.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a>
                            </td>
                            <td>
                                <a data-url="{{ MODULE_URL }}deletelecture/{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"<i class="text-red fa-2x fa fa-close">&nbsp;</i></a>
                            </td>
                    </tr>
                {% endfor %}
            </table>
        </div>
        <!-- /.box-body -->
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
        $vsAdmin.initCheckAll('#form_multi_update_courses', '#chkAllcourses', '.chkcourse');
    });
});

</script>
{% endblock custom_js %}
