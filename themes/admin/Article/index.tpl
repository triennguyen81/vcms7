{% extends 'layout.tpl' %}

{% block header %}
    {{ LANG.t(REQUEST.vs(0) ~ '_header', 'Quản lý Bài viết') }}
{% endblock header %}

{% block custom_css %}
<style type="text/css">
.sticky-wrapper { width: 100% }
</style>
{% endblock %}

{% block body %}
{% if SETTING.s(REQUEST.vs(0) ~ '_search_box', 1) %}
<div class="col-md-12">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-filter text-light-blue"></i>
            <h3 class="box-title">{% lang article_filter = 'Bộ lọc' %}</h3>

            <div class="btn-group btn-group-xs pull-right">
                <button class="btn btn-default" data-widget="collapse"><i class="fa fa-minus"></i></button>
            </div>
        </div>
        <div class="box-body">
            {% include 'Article/search.form.tpl' %}
        </div>
    </div>
</div>
{% endif %}

<div class="col-md-12">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang article_list = 'Danh sách Bài viết' %}</h3>
            <div class="pull-right">
                <div class="btn-group">
                    {% hasperm 'article/full' %}
                    <button data-toggle="modal" data-target="#modal-replace" class="btn btn-default" type="button" title="{% lang noedit article_replace_content = 'Thay thế nội dung' %}"><i class="fa fa-terminal"></i></button>
                    {% endperm %}
                    {% hasperm 'full' %}
                    <button data-toggle="modal" data-target="#modal-reset-path" class="btn btn-default" type="button" title="{% lang noedit path_reset_btn_title = 'Thiết lập lại đường dẫn' %}"><i class="fa fa-code-fork"></i></button>
                    <button data-toggle="modal" data-target="#modal-migrate" class="btn btn-default" type="button" title="{% lang noedit article_migrate_btn_title = 'Chuyển sang module ảo khác' %}"><i class="fa fa-flag"></i></button>
                    {% endperm %}
                </div>
                {% hasperm REQUEST.vs(0)~'/create' %}
                    <hasperm>
                        <a href="{{ MODULE_URL }}create{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}&{{ PAGING.getParameterString|join('&') }}" class="btn btn-info">
                            <i class="fa fa-plus"></i> {% lang article_btn_create = 'Thêm mới' %}
                        </a>
                    </hasperm>
                {% endperm %}
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive">
            <form id="form_multi_update_articles" action="{{ MODULE_URL }}MultiUpdate{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}{{ paramsReturn is defined ? '&' ~ paramsReturn }}" method="post">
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
                                <select name="status" class="form-control">
                                    <option>-- {% lang noedit global_select_status_option = 'Chọn trạng thái cần thay đổi' %} --</option>
                                    <option value="1">{% lang article_active = 'Kích hoạt' %}</option>
                                    <option value="0">{% lang article_hide = 'Ẩn' %}</option>
                                    {% if SETTING.s(REQUEST.vs(0) ~ '_status_home', 0) %}
                                        <option value="{{ constant('VSArticleStatus::ON_HOME') }}">{% lang article_status_home = 'Trang chủ' %}</option>
                                    {% endif %}
                                    {% if SETTING.s(REQUEST.vs(0) ~ '_status_highlight', 0) %}
                                        <option value="{{ constant('VSArticleStatus::HIGHLIGHT') }}">{% lang article_status_highlight = 'Nổi bật' %}</option>
                                    {% endif %}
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
                                <select name="categories[]" class="select-categories form-control" data-placeholder="{% lang noedit article_search_categories_placeholder = 'Nhập vào tiêu đề danh mục' %}"></select>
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
                            <th style="width: 50px">
                                <div id="sticker" class="input-group">
                                    <input name="chkAll" id="chkAllArticles" class="minimal" type="checkbox">
                                </div>
                            </th>
                        {% endif %}
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_id', 1) %}
                            <th style="width: 50px"><a title="{% lang noedit article_sort = 'Sắp xếp theo cột này' %}" href="{{ MODULE_URL }}index&sort=id{{ REQUEST.get('order') == '' ? '&order=desc' }}">ID</a></th>
                        {% endif %}
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_image', 1) %}
                            <th style="width: 120px">{% lang article_picture = 'Hình' %}</th>
                        {% endif %}
                        <th class="sorting"><a title="{% lang noedit article_sort = 'Sắp xếp theo cột này' %}" href="{{ MODULE_URL }}index&sort=title{{ REQUEST.get('order') == '' ? '&order=desc' }}">{{ LANG.t(REQUEST.vs(0) ~ '_title', 'Tiêu đề') }}</a></th>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_categories', 1) %}
                            <th>{% lang article_category = 'Danh mục ' %}</th>
                        {% endif %}
                        {% if SETTING.s(REQUEST.vs(0) ~ '_order_by', 'published_at') == 'order' %}
                            <th style="width: 100px">
                                <a title="{% lang noedit article_sort = 'Sắp xếp theo cột này' %}" href="{{ MODULE_URL }}index&sort=order{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                                    {% lang global_order = 'Thứ tự' %}
                                </a>
                            </th>
                        {% endif %}
                        {% hasperm REQUEST.vs(0)~'/changestatus' %}
                            <th style="width: 80px">
                                <hasperm>{% lang article_status = 'Trạng thái' %}</hasperm>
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
                {% for article in list %}
                    <tr>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_checklist', 1) %}
                            <td>
                            {% if ADMIN.hasPermission(REQUEST.vs(0)~'/editAll') or ADMIN.hasPermission(REQUEST.vs(0)~'/deleteAll') or ADMIN.getId == article.getAuthorId %}
                                <input name="chkId[]" class="minimal chkArticle" type="checkbox" value="{{ article.getId }}">
                            {% endif %}
                            </td>
                        {% endif %}
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_id', 1) %}
                            <td>{{ article.getId }}</td>
                        {% endif %}
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_image', 1) %}
                            <td>
                            {% if FILE.getFeatured(article) is not empty %}
                                <a href="{{ FILE.getFeatured(article).getURL }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ FILE.getFeatured(article).getFileName }}" title="{% lang noedit file_view_image = 'Xem hình đầy đủ' %}">
                                    <img style="max-width: 100px" class="thumbnail" src="{{ FILE.getFeatured(article).getThumbURL(100, 90) }}" alt="{{ FILE.getFeatured(article).file.getName }}" />
                                </a>
                            {% endif %}
                            </td>
                        {% endif %}
                        <td class="article-meta">
                            {% if actions[article.getId] is not empty and actions[article.getId] != ADMIN.getId %}
                            <p class="text-yellow"><i class="fa fa-warning"></i> {% lang article_editing = '<b>%s</b> đang chỉnh sửa bài viết này' actioners[actions[article.getId]].getFullname %}</p>
                            {% endif %}
                            <strong>
                            {% if SETTING.s(REQUEST.vs(0) ~ '_show_public_link', 1) %}
                                <a href="{{ ROOT_URL }}{{ languageBase }}{{ article.getItemSlug }}" target="_blank" title="{% lang noedit article_view_public_title = 'Xem nội dung ngoài website' %}"><i class="fa fa-external-link"></i></a>
                            {% endif %}
                            {% if ADMIN.hasPermission(REQUEST.vs(0)~'/editAll') or ADMIN.getId == article.getAuthorId %}
                                <a title="{% lang noedit article_edit_hint = 'Bấm vào đây để chỉnh sửa tiêu đề' %}" data-name="title" class="editable-text" data-type="text" data-pk="{{ article.getId }}" data-value="{{ article.getTitle }}" data-url="{{ MODULE_URL }}updateField" href="javascript:void(0);">{{ article.getTitle }}</a>
                            {% else %}
                                {{ article.getTitle }}
                            {% endif %}
                            </strong>
                            <ul class="help-block">
                            {% if SETTING.s(REQUEST.vs(0) ~ '_show_author', 1) %}
                                <li>
                                    <a title="{% lang noedit article_sort_field = 'Sắp xếp theo thuộc tính này' %}" href="{{ MODULE_URL }}index&sort=author_profile_id{{ REQUEST.get('order') == '' ? '&order=desc' }}"><i class="fa fa-user"></i></a>
                                    <a title="{% lang noedit article_view_author = 'Xem bài viết gửi bởi' %} {% if article.getAuthorProfileId == 0 %}Root{% else %}{{ authors[article.getAuthorProfileId].getFirstName }}{% endif %}" href="{{MODULE_URL}}&author={{ article.getAuthorProfileId }}">
                                        {{ article.getAuthorProfileId ? authors[article.getAuthorProfileId].getFirstName }}
                                    </a>
                                </li>
                            {% endif %}
                            {% if SETTING.s(REQUEST.vs(0) ~ '_show_publish_datetime', 1) %}
                                <li>
                                    <a title="{% lang noedit article_sort_field = 'Sắp xếp theo thuộc tính này' %}" href="{{ MODULE_URL }}index&sort=published_at{{ REQUEST.get('order') == '' ? '&order=asc' }}"><i class="fa fa-calendar"></i></a>
                                    {{ article.getPublishedAt|date('d/m/Y H:i:s') }}
                                </li>
                            {% endif %}
                            {% if SETTING.s(REQUEST.vs(0) ~ '_public_view_tracking', 0) %}
                                <li>
                                    <i class="fa fa-eye"></i> {{ article.tracking.getViews*1 }}
                                </li>
                            {% endif %}
                            </ul>
                        </td>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_categories', 1) %}
                            <td>
                                {% for category in article.getParents %}
                                {% if not category.isRoot %}<a href="{{ ROOT_URL }}{{ languageBase }}{{ category.getPath }}" target="_blank" title="{% lang noedit article_view_public_title = 'Xem nội dung ngoài website' %}"><i class="fa fa-external-link"></i></a>{% endif %}
                                <a title="{% lang noedit article_view_category = 'Xem bài viết thuộc danh mục' %} {{ category.getTitle }}" href="{{ MODULE_URL }}search&categories[]={{ category.getId }}">
                                    <span class="label label-default">{{ category.getTitle }}</span>
                                </a><br>
                                {% endfor %}
                            </td>
                        {% endif %}
                        {% if SETTING.s(REQUEST.vs(0) ~ '_order_by', 'published_at') == 'order' %}
                        <td>
                            <input readonly tabindex="{{ loop.index}}" name="chkOrder[]" type="text" class="form-control" value="{{ article.getOrder }}" />
                            <input name="hdId[]" type="hidden" class="form-control" value="{{ article.getId }}" />
                        </td>
                        {% endif %}
                        {% hasperm REQUEST.vs(0)~'/edit' %}
                            <td>
                            {% if ADMIN.hasPermission(REQUEST.vs(0)~'/editAll') or (ADMIN.getId == article.getAuthorId and ADMIN.hasPermission(REQUEST.vs(0)~'/approve')) %}
                                <a class="vs-status" data-id="{{ article.getId }}" data-status={{ article.getStatus?'true':'false' }} href="#" title="{% if article.getStatus %}{% lang global_btn_status_enable = 'Trạng thái đang được bật, bấm vào đây để TẮT' %}{% else %}{% lang global_btn_status_disable = 'Trạng thái đang được tắt, bấm vào đây để BẬT' %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ article.getStatus?'on':'off' }}"></i></a>
                            {% else %}
                                <i title="{% if article.getStatus %}{% lang global_status_title_enable = 'Trạng thái đang được BẬT' %}{% else %}{% lang global_status_title_disable = 'Trạng thái đang được TẮT' %}{% endif %}" class="text-muted fa fa-2x fa-toggle-{{ article.getStatus?'on':'off' }}"></i>
                            {% endif %}
                            </td>
                        {% endperm %}
                        <td class="btn-group">
                            {% hasperm REQUEST.vs(0)~'/edit' %}
                                {% if ADMIN.hasPermission(REQUEST.vs(0)~'/editAll') or ADMIN.getId == article.getAuthorId %}
                                    <a class="btn btn-info" title="{% lang noedit article_btn_edit_hint = 'Sửa nội dung bài này' %}" href="{{ MODULE_URL }}edit/{{ article.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}{{ paramsReturn is defined ? '&' ~ paramsReturn }}"><i class="fa fa-edit"></i></a>
                                {% endif %}
                            {% endperm %}
                            {% hasperm REQUEST.vs(0)~'/delete' %}
                                {% if ADMIN.hasPermission(REQUEST.vs(0)~'/deleteAll') or ADMIN.getId == article.getAuthorId %}
                                    <a class="btn btn-danger" title="{% lang noedit article_btn_delete_hint = 'Xoá bài này' %}" data-name="{{ article.getTitle }}" data-url="{{ MODULE_URL }}delete/{{ article.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="fa fa-close"></i></a>
                                {% endif %}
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
{% hasperm 'article/full' %}
{% include 'Article/modal.replace.tpl' %}
{% endperm %}
{% hasperm 'full' %}
{% include 'Article/modal.migrate.tpl' %}
{% include 'Path/reset.modal.tpl' %}
{% endperm %}
{% include 'partials/daterange.picker.tpl' %}
{% include 'File/Input/container.js.tpl' %}
{% include 'partials/editable.tpl' %}
{% include 'partials/modal.confirm.tpl' %}
{% if SETTING.s(REQUEST.vs(0) ~ '_show_checklist', 1) %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
{% endif %}
<script>
$(document).ready(function() {
    {% if SETTING.s(REQUEST.vs(0) ~ '_show_checklist', 1) %}
        $vsAdmin.initCheckAll('#form_multi_update_articles', '#chkAllArticles', '.chkArticle');

        $("#sticker").sticky({topSpacing: 60, zIndex: 999});
    {% endif %}
    {% hasperm REQUEST.vs(0) ~ '/multiChangeCategories' %}
        {% if SETTING.s(REQUEST.vs(0) ~ '_show_categories', 1) %}
    // Apply select2 remote search
    $vsAdmin.selectSearch({
        container: $('.select-categories'),
        url: '{{ MODULE_URL }}suggestCategories',
        tags: false,
        multiple: true
    });
        {% endif %}
    {% endperm %}
});
</script>
{% endblock custom_js %}
