{% extends 'layout.tpl' %}
{% block header %}
    {% lang elarning_class_header = 'Quản lý lớp học' %}
{% endblock header %}
{% block body %}
<div class="col-md-12">
    <div class="box" id='class-box'>
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang class_list = 'Danh sách Lớp học' %}</h3>
            <div class="pull-right">
                {% if filters is not empty %}
                <a href="{{ MODULE_URL }}" class="btn btn-default">{% lang global_btn_view_full = 'Xem đầy đủ' %}</a>
                {% endif %}
                <a href="{{ MODULE_URL }}createclass{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}" class="btn btn-info">{% lang global_btn_create = 'Thêm mới' %}</a>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            {% include 'Elearning/class.search.tpl' %}
            <form id="form_multi_update_articles" action="{{ MODULE_URL }}multiupdate/class&return=elearning/classes" method="post">
            <div class="col-md-2">
                <div id="sticker">
                    <button name="action_multi_change_order" class="btn btn-info btn-multi" type="submit" value="1" title="{% lang noedit global_btn_order_title = 'Cập nhật thứ tự' %}"><i class="fa fa-save"></i></button>
                    <button name="action_multi_delete" class="btn btn-danger btn-multi" type="submit" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i></button>
                </div>
            </div>
            <table id="treetable" class="table dataTable table-responsive table-hover table-striped">
                <thead>
                    <tr>
                        <th>
                            <div id="sticker" class="input-group">
                                <input name="chkAll" id="chkAllArticles" class="minimal" type="checkbox">
                            </div>
                        </th>
                        <th>ID</th>
                        <th class="sorting"><a title="{% lang global_sort = 'Sắp xếp theo cột này' %}" href="{{ MODULE_URL }}classes&sort=title{{ REQUEST.get('order') == '' ? '&order=desc' }}">{% lang lesson_title = 'Tiêu đề' %}</a></th>
                        <th>Mã lớp</th>
                        <th>
                                {% lang lesson_teacher = 'Giảng viên' %}
                        </th>
                        <th style="width: 100px">
                            {% lang classe_register = 'Mở đăng ký' %}
                        </th>
                        <th style="width: 100px">
                            {% lang classe_start = 'Ngày mở lớp' %}
                        </th>
                        <th style="width: 80px">{% lang article_status = 'Trạng thái' %}</th>
                        <th style="width: 80px">{% lang classe_send_email = 'Send Email' %}</th>
                        <th style="width: 40px">{% lang article_edit = 'Sửa' %}</th>
                        <th style="width: 40px">{% lang article_delete = 'Xoá' %}</th>
                    </tr>
                </thead>
                <tbody>
                {% for key, row in classes %}
                    <tr>
                        <td>
                            <input name="chkId[]" class="minimal chkArticle" type="checkbox" value="{{ row.getId }}">
                        </td>
                        <td>{{ row.getId }}</td>
                        <td><a title="{% lang lesson_edit_hint = 'Bấm vào đây để chỉnh sửa tiêu đề' %}" data-name="title" class="editable-text" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getTitle }}" data-url="{{ MODULE_URL }}updateField" href="javascript:void(0);">{{ row.getTitle }}</a></td>
                        <td>{{ row.getSku }}</td>
                        <td>
                            <!-- <a title="{% lang lesson_view_teacher = 'Xem bài giảng bởi' %} {% if row.getTeacherId == 0 %}{% lang elearning_no_teacher = 'Chưa có' %}{% else %}{{ teachers[row.getTeacherId].getName }}{% endif %}" href="{{MODULE_URL}}&teacher={{ row.getTeacherId }}">
                                {{ row.getTeacherId ? teachers[row.getTeacherId].getName }}
                            </a> -->
                            {% for teacher in row.teachers %}
                            <span class="label label-default">{{teacher.getName}}</span>
                            {% endfor %}
                        </td>
                        <td>{{row.getRegisterTime|date('d/m/Y')}}</td>
                        <td>{{row.getStartTime|date('d/m/Y')}}</td>
                        <td>
                            <a class="vs-status" data-extend="class" data-id="{{ row.getId }}" data-status={{ row.getStatus?'true':'false' }} href="#" title="{% if row.getStatus %}{% lang global_btn_status_enable = 'Trạng thái đang được bật, bấm vào đây để TẮT' %}{% else %}{% lang global_btn_status_disable = 'Trạng thái đang được tắt, bấm vào đây để BẬT' %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ row.getStatus?'on':'off' }}"></i></a>
                        </td>
                        <td align="center"><a href="javascript:sendEmail({{ row.getId }})" title="{% lang classe_title_send_email = 'Send mã vào lớp' %}"><i class="fa fa-2x fa-envelope-o" aria-hidden="true"></i></a></td>
                        <td><a title="{% lang article_btn_edit_hint = 'Sửa nội dung bài này' %}" href="{{ MODULE_URL }}editclass/{{ row.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                        <td><a title="{% lang article_btn_delete_hint = 'Xoá bài này' %}" data-url="{{ MODULE_URL }}delete/class/{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                    </tr>
                {% endfor %}
                </tbody>
            </table>
            </form>
        </div><!-- .box-body -->
        <div class="box-footer">
            {% include 'partials/paging.tpl' %}
        </div>
    </div><!-- .box -->
    </div>
{% endblock %}
{% block custom_js %}
{% include 'partials/modal.confirm.tpl' %}
{% include 'partials/daterange.picker.tpl' %}
{% include 'File/Input/container.js.tpl' %}
{% include 'partials/editable.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script>
jQuery(function ($) {
    $(document).ready(function() {
        $vsAdmin.initCheckAll('#form_multi_update_articles', '#chkAllArticles', '.chkArticle');

        $("#sticker").sticky({topSpacing: 60, zIndex: 999});

        /*$('.btn-multi').click(function(e) {
            e.preventDefault();

            var frm = $('#form_multi_update_articles');
            var url = '{{ MODULE_URL }}MultiUpdate';
            frm.attr('action',url);
            frm.submit();
        });*/

        $('.btn-search').click(function(){
            var sTitle = $('#search_title').val();
            var sAuthor = $('#search_author').val();
            var sFrom = $('#search_from').val();
            var sTo = $('#search_to').val();

            var url = '{{ MODULE_URL }}search&title='+sTitle+'&author='+sAuthor+'&from='+sFrom+'&to='+sTo;
            $(location).attr('href',url);
        });
    });
});

</script>
<!-- Set status class -->
<script>
function sendEmail(classid){
    $vsAdmin.blockPage();
    $("#class-box").append("<div class='overlay'><i class='fa fa-refresh fa-spin'></i></div>");
    var url = '{{ MODULE_URL }}sendemail/' + classid;
    $.get(url,{classid: classid}).done(function(data) {

        if (data.result == true) {
            notie.alert(1,data.message,3);
            $(".overlay").remove();
        } else {
            notie.alert(3, data.message, 3);
            $(".overlay").remove();
        }
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
        $(".overlay").remove();
    });

    $vsAdmin.unblockPage();
}

</script>

{% endblock custom_js %}
