{% extends 'layout.tpl' %}
{% block custom_css %}
<style type="text/css">
.sticky-wrapper{
    float: left;
    width: 175px
}
#search_title{
    width: 300px
}
</style>
{% endblock custom_css %}
{% block header %}
    {% if REQUEST.vs(1) == 'searching' %}
        {{ LANG.t(REQUEST.vs(0) ~ '_searching_header', 'Tìm Sản phẩm') }}
    {% else %}
        {{ LANG.t(REQUEST.vs(0) ~ '_header', 'Quản lý Sản phẩm') }}
    {% endif %}
{% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="box box-info">
        <div class="box-body">
            <form action="{{ MODULE_URL }}search" method="post" class="pull-left form-inline">
                <input id="search_title" name="search" type="text" class="form-control" placeholder="{% lang noedit product_search_title_placeholder = 'Nhập vào tiêu đề' %}" value="{{ searchKeyword }}" />
                {% if SETTING.s(REQUEST.vs(0) ~ '_show_categories', 1) %}
                    <select style="width: 200px;" name="categories[]" class="select2 form-control">
                        <option value="">{% lang global_search_all_category = 'Tất cả danh mục' %}</option>
                    {% for row in categories %}
                    {% if not row.isRoot %}
                        {% set listyle = row.getLevel > 0 ? ' style="padding-left: ' ~ (row.getLevel*20) ~ 'px;"' %}
                        <option value="{{ row.getId }}"{{ listyle | raw }}{{ searchCate ==  row.getId ? ' selected="selected"' }}>
                            {{ row.getCategoryTitle(0, '') }}
                        </option>
                    {% endif %}
                    {% endfor %}
                    </select>
                {% endif %}
                {% if SETTING.s(REQUEST.vs(0) ~ '_show_properties', 0) %}
                    <select name="property" class="form-control">
                        <option value="">--- {% lang global_search_not_property = 'Không tìm theo thuộc tính đơn giản' %} ---</option>
                    {% for label in labels %}
                        {% set listyle = label.getLevel > 0 ? ' style="padding-left: ' ~ (label.getLevel*20) ~ 'px;"' %}
                        <option value="{{ label.getId }}"{{ listyle | raw }}{{ searchProperty ==  label.getId ? ' selected="selected"' }}>
                            {{ label.getLabelTitle(0, '') }}
                        </option>
                    {% endfor %}
                    </select>
                {% endif %}
                <div class="input-group">
                    <span class="input-group-btn">
                        <button type="submit" class="btn btn-default">
                            <i class="fa fa-search"></i> {% lang global_search = 'Tìm' %}
                        </button>
                    </span>
                </div>
            </form>
            <div class="pull-right btn-group">
                {% if SETTING.s('product_allow_export',0) %}<a class="btn btn-info" title="{% lang product_export_excel = "Xuất sản phẩm ra file Excel" %}" href="{{ MODULE_URL }}export"><i class="fa fa-download"></i></a>{% endif %}
                {% if SETTING.s('product_allow_import',0) %}<a class="btn btn-info" title="{% lang product_import_excel = "Nhập sản phẩm qua file Excel" %}" data-toggle="modal" data-target="#modal-import" href="#"><i class="fa fa-upload"></i></a>{% endif %}
            </div>
        </div><!-- .box-body -->
    </div><!-- .box.box-info -->
    <form id="form_multi_update_products" action="{{ MODULE_URL }}MultiUpdate" method="post">
    <div class="box box-info">
        <div class="box-header">
            <div id="sticker" class="input-group pull-left">
                <span class="input-group-addon">
                    <input id="chkAllProducts" name="chkAll" class="minimal" type="checkbox">
                </span>
                {% hasperm 'product/edit' %}
                <span class="input-group-btn">
                {% if SETTING.s(REQUEST.vs(0) ~ '_show_properties', 0) %}
                    <select id="list-labels" class="form-control">
                    {% for label in labels %}
                        {% set listyle = label.getLevel > 0 ? ' style="padding-left: ' ~ (label.getLevel*20) ~ 'px;"' %}
                        <option value="{{ label.getId }}"{{ listyle | raw }}>
                            {{ label.getLabelTitle(0, '') }}
                        </option>
                    {% endfor %}
                    </select>
                    <button id="product-update-property" class="btn btn-warning" type="button" title="{% lang noedit product_button_update_property = 'Cập nhật thuộc tính đơn giản của các sản phẩm đã chọn' %}"><i class="fa fa-plus-circle"></i></button>
                    <button id="product-remove-property" class="btn btn-danger" type="button" title="{% lang noedit product_button_remove_property = 'Xóa thuộc tính đơn giản của các sản phẩm đã chọn' %}"><i class="fa fa-times-circle"></i></button>
                {% endif %}
                    <button name="action_multi_change_order" class="btn btn-info" type="submit" value="1" title="{% lang noedit global_btn_order_title = 'Cập nhật thứ tự' %}"><i class="fa fa-sort-numeric-desc"></i></button>
                    <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i></button>
                </span>
                {% endperm %}
            </div>

            <div class="btn-group pull-right">
                <a href="{{ MODULE_URL }}add{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}" class="btn btn-primary" title="{% lang product_add = 'Thêm sản phẩm' %}">
                    <i class="fa fa-plus"></i> {% lang product_add = 'Thêm sản phẩm' %}
                </a>
                <a href="#" data-toggle="dropdown" class="btn btn-primary"><i class="fa fa-caret-down"></i></a>
                <ul class="dropdown-menu">
                    {% set productTypeKey = constant('VSProductType::KEY') %}
                    {% for productType,productTypeLabel in constant('VSProductType::TYPE') %}
                    {% if SETTING.s('product_type_'~productTypeKey[productType],0) %}<li><a href="{{ MODULE_URL }}add/{{ productTypeKey[productType] }}">{{ LANG.t('product_type_'~productTypeKey[productType],productTypeLabel) }}</a></li>{% endif %}
                    {% endfor %}
                </ul>
            </div>

            <div class="clearfix"></div>
        </div><!-- .box-header -->

        <div class="box-body table-responsive no-padding">
            <table id="treetable" class="table table-hover table-striped">
                <thead>
                    <tr>
                        <th>&nbsp;</th>
                        <th><a title="{% lang global_sort = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}&sort=id{{ REQUEST.get('order') == '' ? '&order=desc' }}">ID</a></th>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_image', 1) %}
                            <th>{% lang global_image = 'Hình ảnh' %}</th>
                        {% endif %}
                        <th><a title="{% lang global_sort = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}&sort=title{{ REQUEST.get('order') == '' ? '&order=desc' }}">{{ LANG.t(REQUEST.vs(0) ~ '_title', 'Tiêu đề') }}</a></th>
                        <th>{{ LANG.t(REQUEST.vs(0) ~ '_type', "Loại") }}</th>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_categories', 1) %}
                            <th>{% lang global_category = 'Danh mục' %}</th>
                        {% endif %}
                        {% hasperm 'product/edit' %}
                        <th style="width: 100px"><hasperm><a title="{% lang global_sort = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}&sort=order{{ REQUEST.get('order') == '' ? '&order=desc' }}">{% lang global_order = 'Thứ tự' %}</a></hasperm></th>
                        <th style="width: 80px"><hasperm>{{ LANG.t(REQUEST.vs(0) ~ '_status', 'Trạng thái') }}</hasperm></th>
                        <th style="width: 40px"><hasperm>{{ LANG.t(REQUEST.vs(0) ~ '_edit', 'Sửa') }}</hasperm></th>
                        {% endperm %}
                        {% hasperm 'product/delete' %}
                        <th style="width: 40px"><hasperm>{{ LANG.t(REQUEST.vs(0) ~ '_delete', 'Xoá') }}</hasperm></th>
                        {% endperm %}
                    </tr>
                </thead>
                <tbody>
                    {% for key, row in list %}
                        <tr>
                            {% hasperm 'nolock' 'product/edit' %}
                            <td>
                                <input name="chkId[]" class="minimal chkProduct" type="checkbox" value="{{ row.getId }}">
                            </td>
                            {% endperm %}
                            <td>{{ row.getId }}</td>
                            {% if SETTING.s(REQUEST.vs(0) ~ '_show_image', 1) %}
                            <td>
                                {% if listFiles[key].getImageUrl %}
                                    <a href="{{ listFiles[key].getImageUrl }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ listFiles[key].getFileName }}" title="{% lang file_view_image = 'Xem hình đầy đủ' %}">
                                        <img src="{{ listFiles[key].getImageThumbUrl(100, 90) }}" alt="{{ listFiles[key].getName }}" />
                                    </a>
                                {% endif %}
                            </td>
                            {% endif %}
                            <td><a href="#" data-name="title" class="editable-text" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getTitle }}" data-url="{{ MODULE_URL }}updateField" href="javascript:;">{{ row.getTitle }}</a></td>
                            <td>{{ row.getTypeName }}</td>
                            {% if SETTING.s(REQUEST.vs(0) ~ '_show_categories', 1) %}
                                <td>
                                    {% for category in row.getParents %}
                                        <a href="{{ MODULE_URL }}&categories[]={{ category.getId }}">
                                            <span class="label label-{{ REQUEST.get('category') == category.getId ? 'primary' : 'default' }}">{{ category.getTitle }}</span>
                                        </a>
                                    {% endfor %}
                                </td>
                            {% endif %}
                            {% hasperm 'nolock' 'product/edit' %}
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
                                <td>
                                    <a href="{{ MODULE_URL }}edit/{{ row.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}{{ REQUEST.vs(1) != 'index' ? '&back=' ~ REQUEST.vs() }}">
                                        <i class="fa fa-2x fa-edit">&nbsp;</i>
                                    </a>
                                </td>
                            {% endperm %}
                            {% hasperm 'nolock' 'product/delete' %}
                                <td>
                                    <a data-objact="delete" data-objname="{{ row.getTitle }}" data-objid="{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#">
                                        <i class="text-red fa-2x fa fa-close">&nbsp;</i>
                                    </a>
                                </td>
                            {% endperm %}
                        </tr>
                    {% endfor %}
                </tbody>
            </table>
        </div><!-- .box-body -->

        <div class="box-footer">
            {% hasperm 'product/edit' %}
            <hasperm>
            {#<div class="btn-group">
                <button name="action_multi_change_order" class="btn btn-info" type="submit" value="1" title="{% lang noedit global_btn_order_title = 'Cập nhật thứ tự' %}"><i class="fa fa-sort-numeric-desc"></i> {% lang global_btn_order = 'Sắp xếp' %}</button>
                <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i> {% lang global_btn_delete = 'Xóa' %}</button>
            </div>#}
            </hasperm>
            {% endperm %}
            {% include 'partials/paging.tpl' %}
        </div>
    </div><!-- .box -->
    </form>
</div>
{% include 'Product/import.form.tpl' %}
{% endblock %}

{% block custom_js %}
{% include 'partials/confirm.tpl' %}
{% include 'partials/setStatus.tpl' %}
{% include 'partials/editable.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript">
initCheckAll('#form_multi_update_products', '#chkAllProducts', '.chkProduct');

jQuery(function ($) {
    $(document).ready(function() {
        $("#sticker").sticky({topSpacing: 60, zIndex: 999});

        $('#product-update-property').click(function(){
            var labelId = $('#list-labels').val();
            var listProductIds = document.getElementsByName('chkId[]');
            var listProductChecked = [];

            for (i = 0; i < listProductIds.length; i++) {
                if (listProductIds[i].checked) {
                    listProductChecked.push(listProductIds[i].value);
                }
            }

            if (!listProductChecked.length) {
                swal('{% lang global_error = "Lỗi" %}', '{% lang product_not_checked = "Chưa có sản phẩm nào được chọn" %}', 'error');
                return;
            }

            var request = $.ajax({
                url: "{{ MODULE_URL }}UpdateProperty",
                method: "POST",
                data: {
                    labelId : labelId,
                    productIds : listProductChecked
                }
            });

            request.done(function(data) {
                if (data.success_msg != '') {
                    notie.alert(1, data.success_msg, 3);
                    // location.reload();
                } else {
                    if (data.error_msg != '') {
                        notie.alert(3, data.error_msg, 3);
                    }
                }
            });

            request.fail(function( jqXHR, textStatus ) {
                notie.alert(3, "Ajax request failed: " + textStatus, 3);
            });
        });

        $('#product-remove-property').click(function(){
            var labelId = $('#list-labels').val();
            var listProductIds = document.getElementsByName('chkId[]');
            var listProductChecked = [];

            for (i = 0; i < listProductIds.length; i++) {
                if (listProductIds[i].checked) {
                    listProductChecked.push(listProductIds[i].value);
                }
            }

            if (!listProductChecked.length) {
                swal('{% lang global_error = "Lỗi" %}', '{% lang product_not_checked = "Chưa có sản phẩm nào được chọn" %}', 'error');
                return;
            }

            var request = $.ajax({
                url: "{{ MODULE_URL }}RemoveProperty",
                method: "POST",
                data: {
                    labelId : labelId,
                    productIds : listProductChecked
                }
            });

            request.done(function(data) {
                if (data.success_msg != '') {
                    notie.alert(1, data.success_msg, 3);
                    location.reload();
                } else {
                    if (data.error_msg != '') {
                        notie.alert(3, data.error_msg, 3);
                    }
                }
            });

            request.fail(function( jqXHR, textStatus ) {
                notie.alert(3, "Ajax request failed: " + textStatus, 3);
            });
        });
    });
});
</script>
{% endblock custom_js %}
