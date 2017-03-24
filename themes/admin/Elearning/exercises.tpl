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
                <a href="{{ MODULE_URL }}" class="btn btn-default">{% lang global_btn_view_full = "Xem đầy đủ" %}</a>
                {% endif %}
                <a href="{{ MODULE_URL }}createexercise{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}" class="btn btn-info">{% lang global_btn_create = "Thêm mới" %}</a>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            {% include 'Article/search.form.tpl' %}
            <form id="form_multi_update_articles" action="{{ MODULE_URL }}MultiUpdate" method="post">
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
                        <th style="width: 120px">{% lang article_picture = 'Hình' %}</th>
                        <th class="sorting"><a title="{% lang global_sort = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}index&sort=title{{ REQUEST.get('order') == '' ? '&order=desc' }}">{% lang lesson_title = 'Tiêu đề' %}</a></th>
                        <th>
                            <a title="{% lang global_sort = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}index&sort=teacher_id{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                                {% lang lesson_teacher = 'Giảng viên' %}
                            </a>
                        </th>
                        <th>{% lang lesson_category = "Môn học" %}</th>
                        <th style="width: 80px">{% lang article_status = 'Trạng thái' %}</th>
                        <th style="width: 40px">{% lang article_edit = 'Sửa' %}</th>
                        <th style="width: 40px">{% lang article_delete = 'Xoá' %}</th>
                    </tr>
                </thead>
                <tbody>
                {% for key, row in exercises %}
                    <tr>
                        <td>
                            <input name="chkId[]" class="minimal chkArticle" type="checkbox" value="{{ row.getId }}">
                        </td>
                        <td>{{ row.getId }}</td>
                        <td>
                            {% if listFiles[key].getImageUrl %}
                                <a href="{{ listFiles[key].getImageUrl }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ listFiles[key].getFileName }}" title="{% lang file_view_image = 'Xem hình đầy đủ' %}">
                                    <img src="{{ listFiles[key].getImageThumbUrl(100, 90) }}" alt="{{ listFiles[key].getName }}" />
                                </a>
                            {% endif %}
                        </td>
                        <td><a title="{% lang lesson_edit_hint = "Bấm vào đây để chỉnh sửa tiêu đề" %}" data-name="title" class="editable-text" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getTitle }}" data-url="{{ MODULE_URL }}updateField" href="javascript:void(0);">{{ row.getTitle }}</a></td>
                            <td>
                                <a title="{% lang lesson_view_teacher = "Xem bài giảng bởi" %} {% if row.getTeacherId == 0 %}{% lang elearning_no_teacher = "Chưa có" %}{% else %}{{ teachers[row.getTeacherId].getName }}{% endif %}" href="{{MODULE_URL}}&teacher={{ row.getTeacherId }}">
                                    {{ row.getTeacherId ? teachers[row.getTeacherId].getName }}
                                </a>
                            </td>
                            <td>
                                {% for category in row.getParents %}
                                    <a title="{% lang article_view_category = "Xem bài viết thuộc danh mục" %} {{ category.getTitle }}" href="{{ MODULE_URL }}&category={{ category.getId }}">
                                        <span class="label label-default">
                                            {{ category.getTitle }}
                                        </span>
                                    </a><br>
                                {% endfor %}
                            </td>
                        <td id="td-{{ row.getId }}">
                            {% if row.getStatus %}
                            <a href="javascript:setStatus({{ row.getId }},'disable')" title="{% lang noedit global_btn_enable = 'Trạng thái đang bật, bấm vào đây để TẮT' %}"><i class="fa fa-2x fa-toggle-on"></i></a>
                            {% else %}
                            <a href="javascript:setStatus({{ row.getId }},'enable')" title="{% lang noedit global_btn_disable = 'Trạng thái đang tắt, bấm vào đây để BẬT' %}"><i class="fa fa-2x fa-toggle-off"></i></a>
                            {% endif %}
                        </td>
                        <td><a title="{% lang lesson_btn_edit_hint = "Sửa bài giảng này" %}" href="{{ MODULE_URL }}editexercises/{{ row.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                        <td><a title="{% lang lesson_btn_delete_hint = "Xoá bài giảng này" %}" data-objact="deleteexercise" data-objname="{{ row.getTitle }}" data-objid="{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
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
{% include 'partials/filer.tpl' %}
{% include 'partials/editable.tpl' %}
{% include 'partials/confirm.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript">
jQuery(function ($) {
    $(document).ready(function() {
        initCheckAll('#form_multi_update_articles', '#chkAllArticles', '.chkArticle');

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

<script type="text/javascript">
function setStatus(itemId, status, suffix) {
    blockPage();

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

    unBlockPage();
}
</script>

{% endblock custom_js %}
