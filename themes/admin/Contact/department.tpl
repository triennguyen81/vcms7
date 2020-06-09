{% extends 'layout.tpl' %}
{% block header %}
    {{ LANG.t(REQUEST.vs(0) ~ '_header', 'Quản lý thông tin liên hệ') }}
{% endblock header %}
{% block body %}
<div class="col-md-12">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang contact_department_list = 'Bộ phận' %}</h3>
            <div class="pull-right">
                <a href="{{ MODULE_URL }}create{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}" class="btn btn-info">
                    <i class="fa fa-plus"></i> {% lang article_btn_create = 'Thêm mới' %}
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
                        {% if SETTING.s(REQUEST.vs(0) ~ '_information_show_image', 1) %}
                        <th style="width: 120px">{% lang contact_information_image = 'Hình' %}</th>
                        {% endif %}
                        <th class="sorting"><a title="{% lang noedit article_sort = 'Sắp xếp theo cột này' %}" href="{{ MODULE_URL }}department&sort=title{{ REQUEST.get('order') == '' ? '&order=desc' }}">{% lang contact_department_title = 'Bộ phận' %}</a></th>
                        <th><a title="{% lang noedit contact_sort = 'Sắp xếp theo cột này' %}" href="{{ MODULE_URL }}department&sort=phone{{ REQUEST.get('order') == '' ? '&order=asc' }}">{% lang contact_email = 'Email' %}</a></th>
                        <th><a title="{% lang noedit contact_sort = 'Sắp xếp theo cột này' %}" href="{{ MODULE_URL }}department&sort=phone{{ REQUEST.get('order') == '' ? '&order=asc' }}">{% lang contact_phone = 'Điện thoại' %}</a></th>
                        {#<th style="width: 100px"><a title="{% lang noedit contact_sort = 'Sắp xếp theo cột này' %}" href="{{ MODULE_URL }}department&sort=order{{ REQUEST.get('order') == '' ? '&order=desc' }}">{% lang global_order = 'Thứ tự' %}</a></th>#}
                        <th style="width: 80px">{% lang global_status = 'Trạng thái' %}</th>
                        <th style="width: 100px">{% lang global_action = 'Tác vụ' %}</th>
                    </tr>
                </thead>
                <tbody>
                    {% for key, row in informations %}
                    <tr>
                        <td>{{ row.getId }}</td>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_information_show_image', 1) %}
                        {% set imageInformation = FILE.getFeatured('contact_information', 'image', row.getId) %}
                        <td>
                        {% if imageInformation is not empty %}
                            <a href="{{ imageInformation.getURL }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ imageInformation.getFileName }}" title="{% lang noedit file_view_image = 'Xem hình đầy đủ' %}">
                                <img src="{{ imageInformation.getThumbURL(100, 90) }}" alt="{{ imageInformation.file.getName }}" />
                            </a>
                        {% endif %}
                        </td>
                        {% endif %}
                        <td><a title="{% lang noedit article_edit_hint = 'Bấm vào đây để chỉnh sửa tiêu đề' %}" data-name="name" class="editable-text" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getName }}" data-url="{{ MODULE_URL }}updateField" href="javascript:void(0);">{{ row.getTitle }}</a></td>
                        <td><a>{{ row.email }}</a></td>
                        <td><a>{{ row.phone }}</a></td>
                        {#<td>
                            <input tabindex="{{ loop.index}}" name="chkOrder[]" type="text" class="form-control" value="{{ row.getOrder }}" />
                            <input name="hdId[]" type="hidden" class="form-control" value="{{ row.getId }}" />
                        </td>#}
                        <td id="td-{{ row.getId }}">
                            <a class="vs-status" data-extend='information' data-id="{{ row.getId }}" data-status={{ row.getStatus?'true':'false' }} href="#" title="{% if row.getStatus %}{% lang global_btn_status_enable = 'Trạng thái đang được bật, bấm vào đây để TẮT' %}{% else %}{% lang global_btn_status_disable = 'Trạng thái đang được tắt, bấm vào đây để BẬT' %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ row.getStatus?'on':'off' }}"></i></a>
                        </td>
                        <td class="btn-group">
                            <a class="btn btn-primary" title="{% lang noedit article_btn_edit_hint = 'Sửa nội dung bài này' %}" href="{{ MODULE_URL }}editdepartment/{{ row.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}"><i class="fa fa-edit"></i></a>
                            {% hasperm REQUEST.vs(0)~'/delete' %}<a class="btn btn-danger" title="{% lang noedit article_btn_delete_hint = 'Xoá bài này' %}" data-objact="delete" data-objname="{{ row.getTitle }}" data-objid="{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="fa fa-close"></i></a>{% endperm %}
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
{% if ADMIN.isRoot %}
{% include 'Article/modal.migrate.tpl' %}
{% include 'Path/reset.modal.tpl' %}
{% endif %}
{% include 'partials/daterange.picker.tpl' %}
{% include 'File/Input/container.js.tpl' %}
{% include 'partials/editable.tpl' %}
{% include 'partials/modal.confirm.tpl' %}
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
    });
});

</script>
{% endblock custom_js %}
