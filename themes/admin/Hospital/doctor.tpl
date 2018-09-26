{% extends 'layout.tpl' %}
{% block header %}
    {{ LANG.t(REQUEST.vs(0) ~ '_doctor_header', 'Quản lý bác sĩ') }}
{% endblock header %}

{% block custom_css %}
<style type="text/css">
#sticker { height: 34px;}
.sticky-wrapper { width: 100% }
</style>
{% endblock %}

{% block body %}
{% if SETTING.s(REQUEST.vs(0) ~ '_search_box', 1) %}
<div class="col-md-12">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-filter text-light-blue"></i>
            <h3 class="box-title">{% lang hospital_doctor_filter = 'Bộ lọc' %}</h3>

            <div class="btn-group btn-group-xs pull-right">
                <button class="btn btn-default" data-widget="collapse"><i class="fa fa-minus"></i></button>
            </div>
        </div>
        <div class="box-body">
            {% include 'Hospital/doctor.search.form.tpl' %}
        </div>
    </div>
</div>
{% endif %}

<div class="col-md-12">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang hospital_doctor_list = 'Danh sách Bác sĩ' %}</h3>
            <div class="pull-right">
                <a href="{{ MODULE_URL }}createdoctor{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}" class="btn btn-info">
                    <i class="fa fa-plus"></i> {% lang hospital_doctor_btn_create = "Thêm mới" %}
                </a>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <form id="form_multi_update_doctors" action="{{ MODULE_URL }}MultiUpdate{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}{{ paramsReturn is defined ? '&' ~ paramsReturn }}" method="post">
            <div id="sticker">
                <div class="col-md-12">
                    <div class="col-md-1">
                        <div class="btn-group">
                        {% if ADMIN.hasPermission(REQUEST.vs(0)~'/edit') %}
                            {% if SETTING.s(REQUEST.vs(0) ~ '_order_by', 'published_at') == 'order' %}
                                <button name="action_multi_change_order" class="btn btn-info btn-multi" type="submit" value="1" title="{% lang noedit global_btn_order_title = 'Cập nhật thứ tự' %}"><i class="fa fa-sort-numeric-desc"></i></button>
                            {% endif %}
                        {% endif %}
                        {% if ADMIN.hasPermission(REQUEST.vs(0)~'/delete') %}
                            <button name="action_multi_delete" class="btn btn-danger btn-multi" type="submit" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i></button>
                        {% endif %}
                        </div>
                    </div>
                    {% hasperm REQUEST.vs(0)~'/multiChangeStatus' %}
                        <div class="col-md-2">
                            <div class="input-group">
                                <select name="status" class="vs-select form-control">
                                    <option>-- {% lang noedit global_select_status_option = 'Chọn trạng thái cần thay đổi' %} --</option>
                                    <option value="1">{% lang hospital_doctor_active = 'Kích hoạt' %}</option>
                                    <option value="0">{% lang hospital_doctor_hide = 'Ẩn' %}</option>
                                </select>
                                <span class="input-group-btn">
                                    <button name="action_multi_change_status" class="btn btn-info btn-multi" type="submit" value="1" title="{% lang noedit global_btn_status_title = 'Cập nhật trạng thái' %}"><i class="fa fa-toggle-on"></i></button>
                                </span>
                            </div>
                        </div>
                    {% endperm %}
                    {% hasperm REQUEST.vs(0) ~ '/multiChangeCategories' %}
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_categories', 1) %}
                        <div class="col-md-3">
                            <div class="input-group">
                                <select name="categories[]" class="select-categories form-control" data-placeholder="{% lang noedit doctor_search_categories_placeholder = 'Nhập vào tiêu đề danh mục' %}"></select>
                                <span class="input-group-btn">
                                    <button name="action_multi_add_cates" class="btn btn-info btn-multi" type="submit" value="1" title="{% lang noedit global_btn_add_cates_title = 'Thêm vào các danh mục đã chọn' %}"><i class="fa fa-plus-circle"></i></button>
                                    <button name="action_multi_edit_cates" class="btn btn-info btn-multi" type="submit" value="1" title="{% lang noedit global_btn_edit_cates_title = 'Chuyển đến danh mục đã chọn' %}"><i class="fa fa-edit"></i></button>
                                </span>
                            </div>
                        </div>
                        {% endif %}
                    {% endperm %}
                </div>
            </div>

            <table id="treetable" class="table dataTable table-responsive table-hover table-striped">
                <thead>
                    <tr>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_checklist', 1) %}
                            <th>
                                <div id="sticker" class="input-group">
                                    <input name="chkAll" id="chkAllArticles" class="minimal" type="checkbox">
                                </div>
                            </th>
                        {% endif %}
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_id', 1) %}
                            <th><a title="{% lang noedit doctor_sort = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}index&sort=id{{ REQUEST.get('order') == '' ? '&order=desc' }}">ID</a></th>
                        {% endif %}
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_image', 1) %}
                            <th style="width: 120px">{% lang hospital_doctor_picture = 'Hình' %}</th>
                        {% endif %}
                        <th class="sorting"><a title="{% lang noedit doctor_sort = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}index&sort=title{{ REQUEST.get('order') == '' ? '&order=desc' }}">{{ LANG.t(REQUEST.vs(0) ~ '_doctor_name', 'Họ tên') }}</a></th>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_categories', 1) %}
                            <th>{% lang hospital_doctor_category = 'Khoa' %}</th>
                        {% endif %}
                        {% if SETTING.s(REQUEST.vs(0) ~ '_order_by', 'published_at') == 'order' %}
                            <th style="width: 100px">
                                <a title="{% lang noedit doctor_sort = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}index&sort=order{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                                    {% lang global_order = 'Thứ tự' %}
                                </a>
                            </th>
                        {% endif %}
                        {% hasperm REQUEST.vs(0)~'/changestatus' %}
                            <th style="width: 80px">
                                <hasperm>{% lang hospital_doctor_status = 'Trạng thái' %}</hasperm>
                            </th>
                        {% endperm %}
                        <th style="width: 100px">{% lang global_action = 'Tác vụ' %}</th>
                    </tr>
                </thead>
                <tbody>
                {% set languageBase = '' %}
                {% if not LANG.getContentLanguage.isDefault %}
                    {% set languageBase = LANG.getContentLanguage.getCode~'/' %}
                {% endif %}
                {% for doctor in list %}
                    <tr>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_checklist', 1) %}
                            <td>
                            {% if ADMIN.hasPermission(REQUEST.vs(0)~'/editAll') or ADMIN.hasPermission(REQUEST.vs(0)~'/deleteAll') or ADMIN.getId == doctor.getAuthorId %}
                                <input name="chkId[]" class="minimal chkArticle" type="checkbox" value="{{ doctor.getId }}">
                            {% endif %}
                            </td>
                        {% endif %}
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_id', 1) %}
                            <td>{{ doctor.getId }}</td>
                        {% endif %}
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_image', 1) %}
                            <td>
                            {% set doctorImage = FILE.getFeatured('hospital_doctor', 'image', doctor.getId) %}
                            {% if  doctorImage is not empty %}
                                <a href="{{ doctorImage.getURL }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ doctorImage.getFileName }}" title="{% lang noedit file_view_image = 'Xem hình đầy đủ' %}">
                                    <img src="{{ doctorImage.getThumbURL(100, 90) }}" alt="{{ doctorImage.file.getName }}" />
                                </a>
                            {% endif %}
                            </td>
                        {% endif %}
                        <td>{{ doctor.fullname }}</td>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_categories', 1) %}
                            <td>
                                {% for category in doctor.getParents %}
                                {% if not category.isRoot %}<a href="{{ ROOT_URL }}{{ languageBase }}{{ category.getItemSlug }}" target="_blank" title="{% lang noedit doctor_view_public_title = "Xem nội dung ngoài website" %}"><i class="fa fa-external-link"></i></a>{% endif %}
                                <a title="{% lang noedit doctor_view_category = "Xem bài viết thuộc danh mục" %} {{ category.getTitle }}" href="{{ MODULE_URL }}search&categories[]={{ category.getId }}">
                                    <span class="label label-default">{{ category.getTitle }}</span>
                                </a><br>
                                {% endfor %}
                            </td>
                        {% endif %}
                        {% if SETTING.s(REQUEST.vs(0) ~ '_order_by', 'published_at') == 'order' %}
                        <td>
                            <input tabindex="{{ loop.index}}" name="chkOrder[]" type="text" class="form-control" value="{{ doctor.getOrder }}" />
                            <input name="hdId[]" type="hidden" class="form-control" value="{{ doctor.getId }}" />
                        </td>
                        {% endif %}
                        {% hasperm REQUEST.vs(0)~'/edit' %}
                            <td id="td-{{ doctor.getId }}">
                            {% if ADMIN.hasPermission(REQUEST.vs(0)~'/editAll') or ADMIN.getId == doctor.getAuthorId %}
                                <a class="vs-status" data-extend='doctor' data-id="{{ doctor.getId }}" data-status={{ doctor.getStatus?'true':'false' }} href="#" title="{% if doctor.getStatus %}{% lang global_btn_status_enable = "Trạng thái đang được bật, bấm vào đây để TẮT" %}{% else %}{% lang global_btn_status_disable = "Trạng thái đang được tắt, bấm vào đây để BẬT" %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ doctor.getStatus?'on':'off' }}"></i></a>
                            {% endif %}
                            </td>
                        {% endperm %}
                        <td class="btn-group">
                            {% hasperm ADMIN.hasPermission(REQUEST.vs(0)~'/doctor/edit') %}
                            <a class="btn btn-primary" title="{% lang noedit doctor_btn_edit_hint = "Sửa nội dung bài này" %}" href="{{ MODULE_URL }}editdoctor/{{ doctor.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}{{ paramsReturn is defined ? '&' ~ paramsReturn }}"><i class="fa fa-edit"></i></a>
                            {% endperm %}
                            {% hasperm REQUEST.vs(0)~'/doctor/delete' %}
                            <a class="btn btn-danger" title="{% lang noedit doctor_btn_delete_hint = "Xoá bài này" %}" data-url="{{ MODULE_URL }}delete/doctor/{{ doctor.getId }}" data-extend="doctor" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="fa fa-close"></i></a>
                            {% endperm %}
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
{% hasperm 'doctor/full' %}
{% include 'Article/modal.replace.tpl' %}
{% endperm %}
{% hasperm 'full' %}
{% include 'Article/modal.migrate.tpl' %}
{% include 'Path/reset.modal.tpl' %}
{% endperm %}
{% include 'partials/daterange.picker.tpl' %}
{% include 'File/Input/container.js.tpl' %}
{% include 'partials/editable.tpl' %}
{% include 'partials/confirm.tpl' %}
{% if SETTING.s(REQUEST.vs(0) ~ '_show_checklist', 1) %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
{% endif %}
<script>
$(document).ready(function() {
    {% if SETTING.s(REQUEST.vs(0) ~ '_show_checklist', 1) %}
        $vsAdmin.initCheckAll('#form_multi_update_doctors', '#chkAllArticles', '.chkArticle');

        $("#sticker").sticky({topSpacing: 60, zIndex: 999});
    {% endif %}
    {% hasperm REQUEST.vs(0) ~ '/multiChangeCategories' %}
        {% if SETTING.s(REQUEST.vs(0) ~ '_show_categories', 1) %}
    // Apply select2 remote search
    $vsAdmin.selectSearch({
        container: $('.select-categories'),
        url: '{{ MODULE_URL }}suggestCategories',
        tags: false,
        // multiple: true
    });
        {% endif %}
    {% endperm %}
});
</script>
{% endblock custom_js %}
