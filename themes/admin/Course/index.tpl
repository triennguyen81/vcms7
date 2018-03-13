{% extends 'layout.tpl' %}

{% block header %}
    {% lang course_index_header = 'Quản lý khóa học' %}
{% endblock %}

{% block body %}
<div class="col-md-12">
    <div class="box box-info">
        <div class="box-header">
            <form action="{{ MODULE_URL }}search" method="post">
                <div class="col-md-2">
                    <input name="keyword" type="text" class="form-control" placeholder="{% lang noedit course_search_title_placeholder = 'Nhập vào từ khóa tìm kiếm' %}" value="{{ REQUEST.get('keyword') }}" />
                </div>
                <div class="col-md-10">
                    <button type="submit" class="btn btn-primary btn-search">{% lang course_search_button = 'Tìm kiếm' %}</button>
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
            <h3 class="box-title">{% lang course_list = 'Danh sách Khóa học' %}</h3>
            <div class="pull-right">
                <a href="{{ MODULE_URL }}create" class="btn btn-primary"><i class="fa fa-plus"></i> {% lang course_btn_add = "Thêm Khóa học mới" %}</a>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <table id="treetable" class="table table-responsive table-hover table-striped">
                <tr>
                    <th style="width:20px"><input id="chkAllCourses" name="chkAll" class="minimal" type="checkbox"></th>
                    <th style="width:50px;">ID</th>
                    <th style="width:150px;">{% lang course_image = "Hình ảnh" %}</th>
                    <th style="width:250px">{% lang course_title = 'Tiêu đề' %}</th>
                    <th style="width:250px">{% lang course_subtitle = 'Tiêu đề phụ' %}</th>
                    <th style="width:200px">{% lang course_teacher = 'Tên giảng viên' %}</th>
                    <th style="width:150px">{% lang course_category = 'Danh mục' %}</th>
                    <th style="width:200px">{% lang course_price = 'Học phí' %}</th>
                    <th style="width:270px">{% lang global_type = 'Loại' %}</th>
                    <th style="width:185px">{% lang global_status = 'Trạng thái' %}</th>
                    <th style="width:40px">{% lang global_edit = 'Sửa' %}</th>
                    <th style="width:40px">{% lang global_delete = 'Xoá' %}</th>
                </tr>
                {% for key, row in list %}
                    <tr>
                        <td>
                            <input name="chkId[]" class="minimal chkCourse" type="checkbox" value="{{ row.getId }}">
                        </td>
                        <td>{{ row.getId }}</td>
                        <td>
                            <a href="{{ FILE.getFeatured(row).getURL }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ FILE.getFeatured(row).file.getName }}" title="{% lang file_view_image = 'Xem hình đầy đủ' %}">
                                <img src="{{ FILE.getFeatured(row).getThumbURL(100, 90) }}" alt="{{ FILE.getFeatured(row).file.getName }}" />
                            </a>
                        </td>

                        <td><a href="#" data-name="title" class="editable-text" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getTitle }}" data-url="{{ MODULE_URL }}updateField" href="javascript:;">{{ row.getTitle }}</a></td>
                        <td><a href="#" data-name="subtitle" class="editable-text" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getSubtitle }}" data-url="{{ MODULE_URL }}updateField" href="javascript:;">{{ row.getSubtitle }}</a></td>
                        <td>
                            <label style="color:darkblue;"> {{ row.getTeacher.getLastName ~ ' ' ~ row.getTeacher.getFirstName }} </label>
                        </td>

                        <td>
                                {% for category in row.getParents %}
                                {# {% if not category.isRoot %}<a href="{{ ROOT_URL }}{{ languageBase }}{{ category.getItemSlug }}" target="_blank" title="{% lang noedit article_view_public_title = "Xem nội dung ngoài website" %}"><i class="fa fa-external-link"></i></a>
                                {% else %}<i class="fa fa-external-link text-disabled"></i> {% endif %} #}
                                <a title="{% lang noedit article_view_category = "Xem bài viết thuộc danh mục" %} {{ category.getTitle }}" href="{{ MODULE_URL }}&category={{ category.getId }}">
                                    <span class="label label-default">{{ category.getTitle }}</span>
                                </a><br>
                                {% endfor %}
                        </td>
                        <td>
                          {{ row.getPrice|number_format }} <span style="color:red">{% lang course_currency_default %}</span>
                        </td>

                        <td>
                            <select class="form-control course_type" style="color:darkred;" data-id="{{ row.getId }}">
                            {% for types,value in constant('VSCourseTypes::TYPES') %}
                                <option  value="{{ types }}"{{ row.getType == types ? ' selected' }}>{{ LANG.t('course_type_' ~ types, value) }}</option>
                            {% endfor %}
                            </select>
                        </td>
                        <td>
                           <select class="form-control course_status" style="color:darkred;" data-id="{{ row.getId }}">
                            {% for status,value in constant('VSCourseStatus::STATUS') %}
                                <option  value="{{ status }}"{{ row.getStatus == status ? ' selected' }}>{{ LANG.t('course_status_' ~ status, value) }}</option>
                            {% endfor %}
                            </select>
                        </td>
                        <td><a href="{{ MODULE_URL }}edit/{{ row.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                        <td><a data-url="{{ MODULE_URL }}delete/{{ row.getId }}" data-title="{{ row.getTitle }}" data-toggle="modal" data-target="#modal-confirm" href="#"<i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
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
$(document).ready(function() {
    $vsAdmin.initCheckAll('#form_multi_update_courses', '#chkAllCourses', '.chkCourse');

    $('.course_status').change(function() {
        var courseId = $(this).data('id');
        var status = $(this).val();


        $vsAdmin.post('{{ MODULE_URL }}changeStatus', {
            data: {
                id: courseId,
                status: status
            },
            success: function($response) {
                notie.alert(1, $response.message, 3);
            },
            fail: function($response) {
                notie.alert(3, $response.message, 3);
            }
         })
    });

    $('.course_type').change(function() {
        var courseId = $(this).data('id');
        var type   = $(this).val();


        $vsAdmin.post('{{ MODULE_URL }}changeType', {
             data: {
                id: courseId,
                type: type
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
