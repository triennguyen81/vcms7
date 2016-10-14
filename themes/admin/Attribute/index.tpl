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
                    {% hasperm 'attribute/edit' %}
                    <th style="width: 120px">

                            <div id="sticker" class="input-group">
                                <span class="input-group-addon">
                                    <input id="chkAllAttribute" name="chkAll" class="minimal" type="checkbox">
                                </span>
                                <span class="input-group-btn">
                                    <button name="action_multi_change_order" class="btn btn-info" type="submit" value="1" title="{% lang noedit global_button_order_title = 'Cập nhật thứ tự' %}"><i class="fa fa-save"></i></button>
                                    <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_button_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i></button>
                                </span>
                            </div>

                    </th>
                    {% endperm %}
                    <th>ID</th>
                    <th>{% lang attribute_title = 'Tiêu đề' %}</th>
                    <th>{% lang attribute_public_title = 'Tiêu đề public' %}</th>
                    {% if SETTING.s('attribute_show_image', 0) %}
                        <th>{% lang attribute_image = 'Hình minh họa' %}</th>
                    {% endif %}
                    {% hasperm 'attribute/edit' %}
                    <th>{% lang attribute_title_type = 'Kiểu thuộc tính' %}</th>
                    <th style="width: 100px">{% lang global_order = 'Thứ tự' %}</th>
                    <th style="width: 80px">{% lang attribute_status = 'Trạng thái' %}</th>
                    <th style="width: 40px">{% lang attribute_edit = 'Sửa' %}</th>
                    {% endperm %}
                    {% hasperm 'attribute/delete' %}
                    <th style="width: 40px">{% lang attribute_delete = 'Xoá' %}</th>
                    {% endperm %}
                </tr>
                {% for key, row in list %}
                    <tr>
                        {% hasperm 'nolock' 'attribute/edit' %}
                        <td>
                            <input name="chkId[]" class="minimal chkAttribute" type="checkbox" value="{{ row.getId }}">
                        </td>
                        {% endperm %}
                        <td>{{ row.getId }}</td>
                        <td><a title="{{ row.getIntro }}" href="#" id="attributes_title" class="editableText" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getTitle }}" data-url="{{ MODULE_URL }}updateField">{{ row.getTitle }}</a></td>
                        <td><a title="{{ row.getIntro }}" href="#" id="attributes_public_title" class="editableText" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getPublicTitle }}" data-url="{{ MODULE_URL }}updateField">{{ row.getPublicTitle }}</a></td>
                        {% if SETTING.s('attribute_show_image', 0) %}
                            <td>
                                {% if listFiles[key].getImageUrl %}
                                    <a href="{{ listFiles[key].getImageUrl }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ listFiles[key].getFileName }}" title="{% lang file_view_image = 'Xem hình đầy đủ' %}">
                                        <img src="{{ listFiles[key].getImageThumbUrl(100, 90) }}" alt="{{ listFiles[key].getName }}" />
                                    </a>
                                {% endif %}
                            </td>
                        {% endif %}
                        {% hasperm 'nolock' 'attribute/edit' %}
                        <td>
                            {{ LANG.t('attribute_type_' ~ listType[row.getType]) }}
                        </td>
                        <td>
                            <input name="chkOrder[]" type="text" class="form-control" value="{{ row.getOrder }}" />
                            <input name="hdId[]" type="hidden" class="form-control" value="{{ row.getId }}" />
                        </td>
                        <td id="td-{{ row.getId }}">
                            {% if row.getStatus %}
                            <a href="javascript:setStatus({{ row.getId }},'disable')" title="{% lang noedit global_btn_active = 'Trạng thái đang bật, bấm vào đây để TẮT' %}"><i class="fa fa-2x fa-toggle-on"></i></a>
                            {% else %}
                            <a href="javascript:setStatus({{ row.getId }},'enable')" title="{% lang noedit global_btn_disable = 'Trạng thái đang tắt, bấm vào đây để BẬT' %}"><i class="fa fa-2x fa-toggle-off"></i></a>
                            {% endif %}
                        </td>
                        <td><a href="{{ MODULE_URL }}edit/{{ row.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                        {% endperm %}
                        {% hasperm 'nolock' 'attribute/delete' %}
                        <td><a data-objact="delete" data-objname="{{ row.getTitle }}" data-objid="{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                        {% endperm %}
                    </tr>
                {% endfor %}
            </table>
        </div><!-- .box-body -->
        </form>
        <div class="box-footer">
            {% hasperm 'attribute/edit' %}
            {#<div class="btn-group">
                <button name="action_multi_change_order" class="btn btn-info" type="submit" value="1" title="{% lang noedit global_button_order_title = 'Cập nhật thứ tự' %}"><i class="fa fa-sort-numeric-desc"></i> {% lang global_button_order = 'Sắp xếp' %}</button>
                <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_button_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i> {% lang global_button_delete = 'Xóa' %}</button>
            </div>#}
            {% endperm %}
            {% include 'partials/paging.tpl' %}
        </div>
    </div><!-- .box -->
    </div>
{% endblock %}
{% block custom_js %}
{% include 'Tag/taginput_js.tpl' %}
{% include 'partials/filer.tpl' %}
{% include 'partials/setStatus.tpl' %}
{% include 'partials/editable.tpl' %}
{% include 'partials/confirm.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript">
jQuery(function ($) {
    $(document).ready(function() {
        initCheckAll('#form_multi_update_attribute', '#chkAllAttribute', '.chkAttribute');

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
