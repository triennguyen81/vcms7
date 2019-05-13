{% extends 'layout.tpl' %}
{% block header %}
    {{ LANG.t(REQUEST.vs(0) ~ '_header', 'Quản lý Bài tập') }}
{% endblock header %}
{% block body %}
<div class="col-md-12">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang exercises_list = 'Danh sách Bài tập' %}</h3>
            <div class="pull-right">
                {% if filters is not empty %}
                <a href="{{ MODULE_URL }}" class="btn btn-default">{% lang global_btn_view_full = 'Xem đầy đủ' %}</a>
                {% endif %}
                <a href="{{ MODULE_URL }}createexercise{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}" class="btn btn-info"><i class="fa fa-plus"></i> {% lang global_btn_create = 'Thêm mới' %}</a>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <form id="form_multi_update_articles" action="{{ MODULE_URL }}MultiUpdateExercise" method="post">
            <div class="col-md-2">
                <div id="sticker">
                    <button name="action_multi_change_order" class="btn btn-info btn-multi" type="submit" value="1" title="{% lang noedit global_btn_order_title = 'Cập nhật thứ tự' %}"><i class="fa fa-save"></i></button>
                    <button name="action_multi_delete" class="btn btn-danger btn-multi" type="submit" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i></button>
                </div>
            </div>
            <table id="treetable" class="table dataTable table-responsive table-hover table-striped">
                <thead>
                    <tr>
                        <th style="width: 30px">
                            <div id="sticker" class="input-group">
                                <input name="chkAll" id="chkAllArticles" class="minimal" type="checkbox">
                            </div>
                        </th>
                        <th style="width: 50px">ID</th>
                        {% if SETTING.s('exercise_show_image', 1) %}
                        <th style="width: 120px">{% lang article_picture = 'Hình' %}</th>
                        {% endif %}
                        <th class="sorting"><a title="{% lang global_sort = 'Sắp xếp theo cột này' %}" href="{{ MODULE_URL }}exercises&sort=title{{ REQUEST.get('order') == '' ? '&order=desc' }}">{% lang elearning_lesson_title = 'Tiêu đề' %}</a></th>
                        <th style="width: 160px">
                            <a title="{% lang global_sort = 'Sắp xếp theo cột này' %}" href="{{ MODULE_URL }}index&sort=teacher_id{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                                {% lang elearning_lesson_teacher = 'Giảng viên' %}
                            </a>
                        </th>
                        <th style="width: 80px">{% lang elearning_comment = "Trả lời" %}</th>
                        <th style="width: 120px">{% lang elearning_subject = 'Môn học' %}</th>
                        <th style="width: 80px">{% lang global_status = 'Trạng thái' %}</th>
                        <th style="width: 100px">{% lang global_action = 'Tác vụ' %}</th>
                    </tr>
                </thead>
                <tbody>
                {% for key, row in exercises %}
                    <tr>
                        <td>
                            <input name="chkId[]" class="minimal chkArticle" type="checkbox" value="{{ row.getId }}">
                        </td>
                        <td>{{ row.getId }}</td>
                        {% if SETTING.s('exercise_show_image', 1) %}
                        <td>
                            {% if listFiles[key].getImageUrl %}
                                <a href="{{ listFiles[key].getImageUrl }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ listFiles[key].getFileName }}" title="{% lang file_view_image = 'Xem hình đầy đủ' %}">
                                    <img src="{{ listFiles[key].getImageThumbUrl(100, 90) }}" alt="{{ listFiles[key].getName }}" />
                                </a>
                            {% endif %}
                        </td>
                        {% endif %}
                        <td><a title="{% lang elearning_lesson_edit_hint = 'Bấm vào đây để chỉnh sửa tiêu đề' %}" data-name="title" class="editable-text" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getTitle }}" data-url="{{ MODULE_URL }}updateField" href="javascript:void(0);">{{ row.getTitle }}</a></td>
                        <td>
                            <a title="{% lang elearning_lesson_view_teacher = 'Xem bài giảng bởi' %} {% if row.getTeacherId == 0 %}{% lang elearning_no_teacher = 'Chưa có' %}{% else %}{{ teachers[row.getTeacherId].getName }}{% endif %}" href="{{MODULE_URL}}&teacher={{ row.getTeacherId }}">
                                {{ row.getTeacherId ? teachers[row.getTeacherId].getName }}
                            </a>
                        </td>
                        <td><a href="#"><i class="fa fa-comments" aria-hidden="true"></i></a></td>
                        <td>
                            {% for subject in row.getParents %}
                                <a title="{% lang elearning_view_by_subject = 'Xem bài viết thuộc danh mục' %} {{ subject.getTitle }}" href="{{ MODULE_URL }}&subject={{ subject.getId }}">
                                    <span class="label label-default">
                                        {{ subject.getTitle }}
                                    </span>
                                </a><br>
                            {% endfor %}
                        </td>
                        <td>
                            <a class="vs-status" data-extend='Exercise' data-id="{{ row.getId }}" data-status={{ row.getStatus?'true':'false' }} href="#" title="{% if row.getStatus %}{% lang global_btn_status_enable = 'Trạng thái đang được bật, bấm vào đây để TẮT' %}{% else %}{% lang global_btn_status_disable = 'Trạng thái đang được tắt, bấm vào đây để BẬT' %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ row.getStatus?'on':'off' }}"></i></a>
                        </td>
                        <td class="btn-group">
                            <a class="btn btn-info" title="{% lang elearning_lesson_btn_edit_hint = 'Sửa bài giảng này' %}" href="{{ MODULE_URL }}editexercise/{{ row.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}"><i class="fa fa-edit"></i></a>
                            <a class="btn btn-danger" title="{% lang elearning_lesson_btn_delete_hint = 'Xoá bài giảng này' %}" data-url="{{ MODULE_URL }}delete/exercise/{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="fa fa-close"></i></a>
                        </td>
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
{% include 'partials/daterange.picker.tpl' %}
{% include 'File/Input/container.js.tpl' %}
{% include 'partials/editable.tpl' %}
{% include 'partials/confirm.tpl' %}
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

<script>
function setStatus(itemId, status, suffix) {
    $vsAdmin.blockPage();

    var url = '{{ MODULE_URL }}statusexercise/' + status;
    if(typeof suffix !== 'undefined') url += suffix;
    $.get(url,{ item_id: itemId }).done(function(data) {
        // data = JSON.parse(data);

        if (data.status == true) {
            if(status == 'disable') {
                html = '<a href="javascript:setStatus(' + itemId + ',\'enable\')" title="{{ LANG.t('global_btn_disable',"Đang ở trạng thái vô hiệu hóa, bấm vào đây để kích hoạt") }}"><i class="fa fa-2x fa-toggle-off"></i></a>';
            } else {
                html = '<a href="javascript:setStatus(' + itemId + ',\'disable\')" title="{{ LANG.t('global_btn_enable',"Đang ở trạng thái kích hoạt, bấm vào đây để vô hiệu hóa") }}"><i class="fa fa-2x fa-toggle-on"></i></a>';
            }

            notie.alert(1,data.message,3);
            $('#td-'+itemId).html(html);
        } else {
            notie.alert(3, data.message, 3);
        }
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });

    $vsAdmin.unblockPage();
}
</script>

{% endblock custom_js %}
