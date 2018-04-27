{% extends 'layout.tpl' %}

{% block header %}
    {{ LANG.t(REQUEST.vs(0) ~ '_index_header',"Banner") }}
{% endblock %}

{% block body %}
<div class="col-md-12">
    <div class="box box-info">
        <div class="box-header">
            <form action="{{ MODULE_URL }}search" method="post">
                <div class="col-md-2">
                    <input name="keyword" type="text" class="form-control" placeholder="{% lang noedit email_search_title_placeholder = 'Nhập vào từ khóa tìm kiếm' %}" value="{{ REQUEST.get('keyword') }}" />
                </div>
                <div class="col-md-10">
                    <button type="submit" class="btn btn-primary btn-search">{% lang email_search_button = 'Tìm kiếm' %}</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="col-md-12">
    <form action="{{ MODULE_URL }}MultiUpdate" method="post" id="form_multi_update_banners">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{{ LANG.t(REQUEST.vs(0) ~ '_list', 'Danh sách Banner') }}</h3>
            {% if SETTING.s('banner_add_button', 1) %}
            <div class="pull-right">
            {% hasperm 'banner/add' %}
                <hasperm>
                    <a href="{{ MODULE_URL }}add" class="btn btn-primary"><i class="fa fa-plus"></i> {% lang banner_btn_add = "Thêm Banner mới" %}</a>
                </hasperm>
            {% endperm %}
            </div>
        {% endif %}
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <table id="treetable" class="table table-responsive table-hover table-striped">
                <tr>
                    {% if ADMIN.hasPermission('banner/changeorder') or ADMIN.hasPermission('banner/delete') %}
                    {% if SETTING.s('banner_id_button', 1) %}
                        <th style="width:20px"><input id="chkAllBanners" name="chkAll" class="minimal" type="checkbox"></th>
                    {% endif %}
                    {% endif %}
                    <th style="width:50px;">ID</th>
                    <th style="width:150px;">{% lang banner_photo = "Hình ảnh" %}</th>
                    <th style="width:250px">{% lang banner_title = 'Tiêu đề' %}</th>
                    {% if SETTING.s('banner_show_not_approved', 0) %}
                        <th style="width:200px">{% lang banner_not_approved = 'Chưa duyệt' %}</th>
                    {% endif %}
                    <th>{% lang banner_description = "Mô tả" %}</th>
                    <th style="200px">{% lang banner_code = 'Khóa' %}</th>
                    {% hasperm 'banner/changeorder' %}
                        <th style="width:100px"><hasperm>{% lang global_order = 'Thứ tự' %}</hasperm></th>
                    {% endperm %}
                    {% if SETTING.s('banner_status_button', 1) %}
                    {% hasperm 'banner/changestatus' %}
                        <th style="width:80px"><hasperm>{% lang global_status = 'Trạng thái' %}</hasperm></th>
                    {% endperm %}
                    {% endif %}
                     {% if SETTING.s('banner_edit_button', 1) %}
                    {% hasperm 'banner/edit' %}
                        <th style="width:40px"><hasperm>{% lang global_edit = 'Sửa' %}</hasperm></th>
                    {% endperm %}
                    {% endif %}
                     {% if SETTING.s('banner_delete_button', 1) %}
                    {% hasperm 'banner/delete' %}
                        <th style="width:40px"><hasperm>{% lang global_delete = 'Xoá' %}</hasperm></th>
                    {% endperm %}
                     {% endif %}
                </tr>
                {% for banner in list if ADMIN.hasPermission('banner/index/' ~ banner.getId) %}
                    <tr>
                        {% if ADMIN.hasPermission('banner/changeorder') or ADMIN.hasPermission('banner/delete') %}
                            {% if SETTING.s('banner_id_button', 1) %}
                                <td>
                                    <input name="chkId[]" class="minimal chkBanner" type="checkbox" value="{{ banner.getId }}">
                                </td>
                            {% endif %}
                        {% endif %}
                        <td>{{ banner.getId }}</td>
                        <td>
                        {% if FILE.getFeatured(banner) is not empty %}
                            <a href="{{ FILE.getFeatured(banner).getURL }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ FILE.getFeatured(banner).file.getName }}" title="{% lang file_view_image = 'Xem hình đầy đủ' %}">
                                <img src="{{ FILE.getFeatured(banner).getThumbURL(100, 90) }}" alt="{{ FILE.getFeatured(banner).file.getName }}" />
                            </a>
                        {% endif %}
                        </td>
                        <td><a href="#" data-name="title" class="editable-text" data-type="text" data-pk="{{ banner.getId }}" data-value="{{ banner.getTitle }}" data-url="{{ MODULE_URL }}updateField" href="javascript:;">{{ banner.getTitle }}</a></td>
                        {% if SETTING.s('banner_show_not_approved', 0) %}
                            <td><span class="label label-warning">{{ FILE.getNotApproved(banner) ?: '' }}</span></td>
                        {% endif %}
                        <td>{{ banner.getDescription }}</td>
                        <td>{{ banner.getKey }}</td>
                        {% hasperm 'banner/changeorder' %}
                            <td>
                                <hasperm>
                                    <input name="chkOrder[]" type="text" class="form-control" value="{{ banner.getOrder }}" />
                                    <input name="hdId[]" type="hidden" class="form-control" value="{{ banner.getId }}" />
                                </hasperm>
                            </td>
                        {% endperm %}
                        {% if SETTING.s('banner_status_button', 1) %}
                        {% hasperm 'banner/changeorder' %}
                            <td id="td-{{ banner.getId }}">
                                <hasperm>
                                    <a class="vs-status" data-id="{{ banner.getId }}" data-status={{ banner.getStatus?'true':'false' }} href="#" title="{% if banner.getStatus %}{% lang global_btn_status_enable = "Trạng thái đang được bật, bấm vào đây để TẮT" %}{% else %}{% lang global_btn_status_disable = "Trạng thái đang được tắt, bấm vào đây để BẬT" %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ banner.getStatus?'on':'off' }}"></i></a>
                                </hasperm>
                            </td>
                        {% endperm %}
                    {% endif %}
                         {% if SETTING.s('banner_edit_button', 1) %}
                        {% hasperm 'nolock' 'banner/edit' %}
                            <td><a href="{{ MODULE_URL }}edit/{{ banner.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                        {% endperm %}
                    {% endif %}
                        {% if SETTING.s('banner_delete_button', 1) %}
                        {% hasperm 'nolock' 'banner/delete' %}
                            <td><a data-url="{{ MODULE_URL }}delete/{{ banner.getId }}" data-title="{{ banner.getTitle }}" data-toggle="modal" data-target="#modal-confirm" href="#"<i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                        {% endperm %}
                    {% endif %}
                    </tr>
                {% endfor %}
            </table>
        </div>
        <!-- /.box-body -->
        {% if SETTING.s('banner_sort_button', 1) %}
        <div class="box-footer">
            <div class="btn-group">
                {% hasperm 'nolock' 'banner/changeorder' %}
                    <button name="action_multi_change_order" class="btn btn-info" type="submit" value="1" title="{% lang noedit global_btn_order_title = 'Cập nhật thứ tự' %}"><i class="fa fa-sort-numeric-asc"></i> {% lang global_btn_order = 'Sắp xếp' %}</button>
                {% endperm %}
                {% hasperm 'nolock' 'banner/delete' %}
                    <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i> {% lang global_btn_delete = 'Xóa' %}</button>
                {% endperm %}
            </div>
            {% include 'partials/paging.tpl' %}
        </div>
    {% endif %}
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
        $vsAdmin.initCheckAll('#form_multi_update_banners', '#chkAllBanners', '.chkBanner');
    });
});
</script>
{% endblock custom_js %}
