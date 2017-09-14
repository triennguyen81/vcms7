{% extends 'layout.tpl' %}
{% block header %}
    {{ LANG.t(REQUEST.vs(0) ~ '_header', 'Quản lý Bài viết') }}
{% endblock header %}
{% block body %}
<div class="col-md-12">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang contact_department_list = 'Danh sách nhân viên' %}</h3>
            <div class="pull-right">
                {% if ADMIN.isRoot %}
                <div class="btn-group">
                    <button data-toggle="modal" data-target="#modal-reset-path" class="btn btn-default" type="button" title="{% lang noedit path_reset_btn_title = "Thiết lập lại đường dẫn" %}"><i class="fa fa-code-fork"></i></button>
                    <button data-toggle="modal" data-target="#modal-migrate" class="btn btn-default" type="button" title="{% lang noedit article_migrate_btn_title = "Chuyển sang module ảo khác" %}"><i class="fa fa-flag"></i></button>
                </div>
                {% endif %}
                <a href="{{ MODULE_URL }}create{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}" class="btn btn-info">
                    {% lang article_btn_create = "Thêm mới" %}
                </a>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <form id="form_multi_update_articles" action="{{ MODULE_URL }}MultiUpdate" method="post">
            <table id="treetable" class="table dataTable table-responsive table-hover table-striped">
                <thead>
                    <tr>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_id', 1) %}
                            <th>ID</th>
                        {% endif %}
                        <th class="sorting"><a title="{% lang noedit article_sort = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}department&sort=title{{ REQUEST.get('order') == '' ? '&order=desc' }}">{% lang contact_title = 'Họ và Tên' %}</a></th>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_author', 1) %}
                            <th>
                                <a title="{% lang noedit contact_sort = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}department&sort=author_id{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                                    {% lang contact_author = 'Chức vụ' %}
                                </a>
                            </th>
                        {% endif %}
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_categories', 1) %}
                            <th>{% lang contact_category = "Phòng Ban " %}</th>
                        {% endif %}
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_publish_datetime', 1) %}
                            <th>
                                <a title="{% lang noedit contact_sort = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}department&sort=published_at{{ REQUEST.get('order') == '' ? '&order=asc' }}">
                                    {% lang contact_published = 'Số Điện Thoại' %}
                                </a>
                            </th>
                        {% endif %}
                        {% if SETTING.s(REQUEST.vs(0) ~ '_order_by', 'published_at') == 'order' %}
                        <th style="width: 100px">
                            <a title="{% lang noedit contact_sort = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}department&sort=order{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                                {% lang global_order = 'Thứ tự' %}
                            </a>
                        </th>
                        {% endif %}
                        <th style="width: 40px">{% lang contact_edit = 'Sửa' %}</th>
                        {% hasperm REQUEST.vs(0)~'/delete' %}<th style="width: 40px">{% lang article_delete = 'Xoá' %}</th>{% endperm %}
                    </tr>
                </thead>
                <tbody>
                {% set languageBase = '' %}
                {% if not LANG.getContentLanguage.isDefault %}
                    {% set languageBase = LANG.getContentLanguage.getCode~'/' %}
                {% endif %}
                {% for key, row in list %}
                    <tr>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_id', 1) %}
                            <td>{{ row.getId }}</td>
                        {% endif %}
                        <td>
                            <a title="{% lang noedit article_edit_hint = "Bấm vào đây để chỉnh sửa tiêu đề" %}" data-name="name" class="editable-text" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getName }}" data-url="{{ MODULE_URL }}updateField" href="javascript:void(0);">{{ row.getName }}</a>
                        </td>
                        <td>
                            <a>{{ row.getPostion }}</a>
                        </td>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_categories', 1) %}
                            <td>
                                {% for category in row.getParents %}
                                {% if not category.isRoot %}<a href="{{ ROOT_URL }}{{ languageBase }}{{ category.getItemSlug }}" target="_blank" ><i class="fa fa-external-link"></i></a>{% endif %}
                                <a title="{% lang noedit article_view_category = "Xem bài viết thuộc danh mục" %} {{ category.getTitle }}" href="{{ MODULE_URL }}&category={{ category.getId }}">
                                    <span class="label label-default">{{ category.getTitle }}</span>
                                </a><br>
                                {% endfor %}
                            </td>
                        {% endif %}
                        
                        <td>
                            <a>{{ row.getPhone }}</a>
                        </td>
                        <td><a title="{% lang noedit article_btn_edit_hint = "Sửa nội dung bài này" %}" href="{{ MODULE_URL }}edit/{{ row.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                        {% hasperm REQUEST.vs(0)~'/delete' %}<td><hasperm><a title="{% lang noedit article_btn_delete_hint = "Xoá bài này" %}" data-objact="delete" data-objname="{{ row.getTitle }}" data-objid="{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></hasperm></td>{% endperm %}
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
{% if ADMIN.isRoot %}
{% include 'Article/migrate.modal.tpl' %}
{% include 'Path/reset.modal.tpl' %}
{% endif %}
{% include 'partials/daterange.picker.tpl' %}
{% include 'File/Input/container.js.tpl' %}
{% include 'partials/setStatus.tpl' %}
{% include 'partials/editable.tpl' %}
{% include 'partials/confirm.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript">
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
    });
});

</script>
{% endblock custom_js %}
