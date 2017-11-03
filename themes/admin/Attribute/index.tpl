{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('attribute_index_header',"Quản Lý Thuộc Tính") }} {% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="box box-info">
        <div class="box-header">
            <form action="{{ MODULE_URL }}search" method="post" class="pull-left form-inline">
                <input id="search_title" name="kw" type="text" class="form-control" placeholder="{% lang noedit attribute_search_title_placeholder = 'Nhập vào tiêu đề' %}" value="{{ searchKeyword }}" />

                <div class="input-group">
                    <span class="input-group-btn">
                        <button type="submit" class="btn btn-default">
                            <i class="fa fa-search"></i> {% lang global_search = 'Tìm' %}
                        </button>
                    </span>
                </div>

            </form>

            <div class="pull-right">
                <a href="{{ MODULE_URL }}add" class="btn btn-primary" title="{% lang attribute_add = 'Thêm thuộc tính' %}">
                    <i class="fa fa-plus"></i> {% lang attribute_add = 'Thêm thuộc tính' %}
                </a>
            </div>

            <div class="clearfix"></div>
        </div><!-- .box-header -->
        <form id="form_multi_update_attribute" action="{{ MODULE_URL }}MultiUpdate" method="post">
        <div class="box-body table-responsive no-padding">
            <table id="treetable" class="table table-hover">
                <tr>
                    {% if ADMIN.hasPermission('attribute/changeorder') or ADMIN.hasPermission('attribute/delete') %}
                        <th style="width: 120px">
                            <div id="sticker" class="input-group">
                                <span class="input-group-addon">
                                    <input id="chkAllAttribute" name="chkAll" class="minimal" type="checkbox">
                                </span>
                                <span class="input-group-btn">
                                {% hasperm 'attribute/changeorder' %}
                                    <button name="action_multi_change_order" class="btn btn-info" type="submit" value="1" title="{% lang noedit global_btn_order_title = 'Cập nhật thứ tự' %}"><i class="fa fa-save"></i></button>
                                {% endperm %}
                                {% hasperm 'attribute/delete' %}
                                    <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i></button>
                                {% endperm %}
                                </span>
                            </div>
                        </th>
                    {% endif %}
                    <th>ID</th>
                    <th>{% lang attribute_title = 'Tiêu đề' %}</th>
                    <th>{% lang attribute_public_title = 'Tiêu đề public' %}</th>
                    {% if SETTING.s('attribute_show_image', 0) %}
                        <th>{% lang attribute_image = 'Hình minh họa' %}</th>
                    {% endif %}
                    <th>{% lang attribute_title_type = 'Kiểu thuộc tính' %}</th>
                    {% hasperm 'attribute/changeorder' %}
                        <th style="width: 100px">{% lang global_order = 'Thứ tự' %}</th>
                    {% endperm %}
                    {% hasperm 'attribute/changestatus' %}
                        <th style="width: 80px">{% lang attribute_status = 'Trạng thái' %}</th>
                    {% endperm %}
                    {% hasperm 'attribute/edit' %}
                        <th style="width: 40px">{% lang attribute_edit = 'Sửa' %}</th>
                    {% endperm %}
                    {% hasperm 'attribute/delete' %}
                        <th style="width: 40px">{% lang attribute_delete = 'Xoá' %}</th>
                    {% endperm %}
                </tr>
                {% for key, row in list %}
                    <tr>
                        {% if ADMIN.hasPermission('attribute/changeorder') or ADMIN.hasPermission('attribute/delete') %}
                            <td>
                                <input name="chkId[]" class="minimal chkAttribute" type="checkbox" value="{{ row.getId }}">
                            </td>
                        {% endif %}
                        <td>{{ row.getId }}</td>
                        <td><a title="{{ row.getIntro }}" href="#" data-name="title" class="editable-text" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getTitle }}" data-url="{{ MODULE_URL }}updateField">{{ row.getTitle }}</a></td>
                        <td><a title="{{ row.getIntro }}" href="#" data-name="public_title" class="editable-text" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getPublicTitle }}" data-url="{{ MODULE_URL }}updateField">{{ row.getPublicTitle }}</a></td>
                        {% if SETTING.s('attribute_show_image', 0) %}
                            <td>
                                {% if listFiles[key].getImageUrl %}
                                    <a href="{{ listFiles[key].getImageUrl }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ listFiles[key].getFileName }}" title="{% lang file_view_image = 'Xem hình đầy đủ' %}">
                                        <img src="{{ listFiles[key].getImageThumbUrl(100, 90) }}" alt="{{ listFiles[key].getName }}" />
                                    </a>
                                {% endif %}
                            </td>
                        {% endif %}
                        <td>
                            {{ LANG.t('attribute_type_' ~ row.getType) }}
                        </td>
                        {% hasperm 'nolock' 'attribute/changeorder' %}
                            <td>
                                <input name="chkOrder[]" type="text" class="form-control" value="{{ row.getOrder }}" />
                                <input name="hdId[]" type="hidden" class="form-control" value="{{ row.getId }}" />
                            </td>
                        {% endperm %}
                        {% hasperm 'nolock' 'attribute/changestatus' %}
                            <td><a class="vs-status" data-id="{{ row.getId }}" data-status={{ row.getStatus?'true':'false' }} href="#" title="{% if row.getStatus %}{% lang global_btn_status_enable = "Trạng thái đang được bật, bấm vào đây để TẮT" %}{% else %}{% lang global_btn_status_disable = "Trạng thái đang được tắt, bấm vào đây để BẬT" %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ row.getStatus?'on':'off' }}"></i></a></td>
                        {% endperm %}
                        {% hasperm 'nolock' 'attribute/edit' %}
                            <td><a href="{{ MODULE_URL }}edit/{{ row.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                        {% endperm %}
                        {% hasperm 'nolock' 'attribute/delete' %}
                            <td><a data-url="{{ MODULE_URL }}delete/{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                        {% endperm %}
                    </tr>
                {% endfor %}
            </table>
        </div><!-- .box-body -->
        </form>
        <div class="box-footer">
            {% hasperm 'attribute/edit' %}
            {#<div class="btn-group">
                <button name="action_multi_change_order" class="btn btn-info" type="submit" value="1" title="{% lang noedit global_btn_order_title = 'Cập nhật thứ tự' %}"><i class="fa fa-sort-numeric-desc"></i> {% lang global_btn_order = 'Sắp xếp' %}</button>
                <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i> {% lang global_btn_delete = 'Xóa' %}</button>
            </div>#}
            {% endperm %}
            {% include 'partials/paging.tpl' %}
        </div>
    </div><!-- .box -->
    </div>
{% endblock %}
{% block custom_js %}
{% include 'File/Input/container.js.tpl' %}
{% include 'partials/editable.tpl' %}
{% include 'partials/confirm.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript">
jQuery(function ($) {
    $(document).ready(function() {
        $vsAdmin.initCheckAll('#form_multi_update_attribute', '#chkAllAttribute', '.chkAttribute');

        $("#frm").validate({
            rules: {
                articles_title: {
                    required: true
                },
                articles_slug: {
                    required: true
                },
                articles_categories_id: {
                    required: true
                }
            }
        });

        $("#sticker").sticky({topSpacing: 60, zIndex: 999});
    });
});

</script>
{% endblock custom_js %}
