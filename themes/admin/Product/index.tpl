{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ ADMIN_THEME_URL }}Product/assets/css/dist/style.css">
<style type="text/css">
#sticker, .product-index-sticky { float: left; width: 200px; }
#search_title{
    width: 300px
}
.more-categories { display: none; }

table img { max-width: 100px; }
</style>
{% endblock custom_css %}
{% block header %}
    {% if REQUEST.vs(1) == 'searching' %}
        {% lang global_searching_header = 'Tìm Sản phẩm' %}
    {% else %}
        {% lang global_header = 'Quản lý Sản phẩm' %}
    {% endif %}
{% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="box box-info">
        <div class="box-body">
            <form action="{{ MODULE_URL }}search" method="post" class="pull-left form-inline">
                <input id="search_title" name="search" type="text" class="form-control" placeholder="{% lang noedit product_search_title_placeholder = 'Nhập vào tiêu đề' %}" value="{{ REQUEST.get('search') }}" />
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
                {% if SETTING.s('product_allow_export',0) %}<a class="btn btn-info" title="{% lang product_export_excel = 'Xuất sản phẩm ra file Excel' %}" href="{{ MODULE_URL }}export"><i class="fa fa-download"></i></a>{% endif %}
                {% if SETTING.s('product_allow_import',0) %}<a class="btn btn-info" title="{% lang product_import_excel = 'Nhập sản phẩm qua file Excel' %}" data-toggle="modal" data-target="#modal-import" href="#"><i class="fa fa-upload"></i></a>{% endif %}
            </div>
        </div><!-- .box-body -->
    </div><!-- .box.box-info -->
    <form id="form_multi_update_products" action="{{ MODULE_URL }}MultiUpdate" method="post">
    <div class="box box-info">
        <div class="box-header">
            {% hasperm 'product/edit' %}
            <div id="sticker" class="input-group pull-left">
                <span class="input-group-addon">
                    <input id="chkAllProducts" name="chkAll" class="minimal" type="checkbox">
                </span>
                <span class="input-group-btn">
                    <button name="action_multi_change_order" class="btn btn-info" type="submit" value="1" title="{% lang noedit global_btn_order_title = 'Cập nhật thứ tự' %}"><i class="fa fa-sort-numeric-desc"></i></button>
                    <input id="product-multi-delete" type="hidden" name="action_multi_delete" value="0"/>
                    <button data-callback='callbackProductMultiDelete' data-title="{% lang noedit product_selected = 'Sản phẩm đã chọn' %}" data-toggle="modal" data-target="#modal-confirm" data-confirm-title="{% lang noedit product_multi_delete_confirm_title = 'Bạn có chắc muốn xoá sản phẩm đã chọn' %}" data-message="{% lang noedit product_delete_message = 'Toàn bộ dữ liệu sản phẩm sẽ bị xoá ngoại trừ tên và mã, lịch sử thay đổi giá để lưu trong dữ liệu thống kê.' %}" class="btn btn-danger" type="button" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i></button>
                </span>
            </div>
            {% endperm %}
            <div class="btn-group pull-right">
                {% if SETTING.s('product_quantity_tracking',0) == 1 %}
                <a href="{{ MODULE_URL }}quantity" class="btn btn-info">
                    <i class="fa fa-plus"></i> {% lang product_btn_quantity = 'Cập nhật số lượng' %}
                </a>
                {% endif %}
                {% hasperm 'full' %}
                <button data-toggle="modal" data-target="#modal-reset-path" class="btn btn-default" type="button" title="{% lang noedit path_reset_btn_title = 'Thiết lập lại đường dẫn' %}"><i class="fa fa-code-fork"></i></button>
                {% endperm %}
                {% hasperm 'product/add' %}
                <a href="{{ MODULE_URL }}add{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}" class="btn btn-primary" title="{% lang product_add = 'Thêm sản phẩm' %}">
                    <i class="fa fa-plus"></i> {% lang product_add = 'Thêm sản phẩm' %}
                </a>
                {% endperm %}
                {% if SETTING.s('product_enable_type', 0) %}
                <a href="#" data-toggle="dropdown" class="btn btn-primary"><i class="fa fa-caret-down"></i></a>
                <ul class="dropdown-menu">
                    {% set productTypeKey = constant('VSProductType::KEY') %}
                    {% for productType,productTypeLabel in constant('VSProductType::TYPE') %}
                    {% if SETTING.s('product_type_'~productTypeKey[productType],0) %}<li><a href="{{ MODULE_URL }}add/{{ productTypeKey[productType] }}">{{ LANG.t('product_type_'~productTypeKey[productType],productTypeLabel) }}</a></li>{% endif %}
                    {% endfor %}
                </ul>
                {% endif %}
            </div>

            <div class="clearfix"></div>
        </div><!-- .box-header -->

        <div class="box-body table-responsive no-padding">
            <table id="treetable" class="table table-hover table-striped">
                <thead>
                    <tr>
                        {% hasperm 'product/edit' %}
                        <th style="width: 30px">&nbsp;</th>
                        {% endperm %}
                        <th><a title="{% lang noedit global_sort = 'Sắp xếp theo cột này' %}" href="{{ MODULE_URL }}&sort=id{{ REQUEST.get('order') == '' ? '&order=desc' }}">ID</a></th>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_image', 1) %}
                        <th style="width: 100px">{% lang global_image = 'Hình ảnh' %}</th>
                        {% endif %}
                        <th><a title="{% lang noedit global_sort = 'Sắp xếp theo cột này' %}" href="{{ MODULE_URL }}&sort=title{{ REQUEST.get('order') == '' ? '&order=desc' }}">{% lang global_title = 'Tiêu đề' %}</a></th>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_price', 1) %}<th>{% lang product_price = 'Giá bán' %}</th>{% endif %}
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_type', 0) %}<th>{% lang product_type = 'Loại' %}</th>{% endif %}
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_categories', 1) %}
                            <th style="width: 250px">{% lang global_category = 'Danh mục' %}</th>
                        {% endif %}
                        {% hasperm 'product/edit' %}
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_order', 1) %}<th style="width: 100px"><hasperm><a title="{% lang noedit global_sort = 'Sắp xếp theo cột này' %}" href="{{ MODULE_URL }}&sort=order{{ REQUEST.get('order') == '' ? '&order=desc' }}">{% lang global_order = 'Thứ tự' %}</a></hasperm></th>{% endif %}
                        <th style="width: 80px"><hasperm>{% lang global_status = 'Trạng thái' %}</hasperm></th>
                        {% endperm %}
                    </tr>
                </thead>
                <tbody>
                    {% set disablePublic = SETTING.s('global_disable_public', 0) %}
                    {% set languageBase = '' %}
                    {% if not LANG.getContentLanguage.isDefault %}
                        {% set languageBase = LANG.getContentLanguage.getCode~'/' %}
                    {% endif %}
                    {% for key, row in products %}
                        <tr>
                            {% hasperm 'nolock' 'product/edit' %}
                            <td>
                                <input name="chkId[]" class="minimal chkProduct" type="checkbox" value="{{ row.getId }}">
                            </td>
                            {% endperm %}
                            <td>{{ row.getId }}</td>
                            {% if SETTING.s(REQUEST.vs(0) ~ '_show_image', 1) %}
                            <td>
                                {% if FILE.getFeatured(row) is not empty %}
                                    <a href="{{ FILE.getFeatured(row).getURL }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ FILE.getFeatured(row).file.getName }}" title="{% lang file_view_image = 'Xem hình đầy đủ' %}">
                                        <img src="{{ FILE.getFeatured(row).getThumbURL(100, 90) }}" alt="{{ FILE.getFeatured(row).file.getName }}" />
                                    </a>
                                {% endif %}
                            </td>
                            {% endif %}
                            <td>{% if disablePublic == 0 %}<a href="{{ ROOT_URL }}{{ languageBase }}{{row.getItemSlug }}" target="_blank" title="{% lang noedit product_view_public_title = 'Xem nội dung ngoài website' %}"><i class="fa fa-external-link"></i></a>{% endif %}
                                {% hasperm 'nolock' 'product/edit' %}<a href="#" data-name="title" class="editable-text" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getTitle }}" data-url="{{ MODULE_URL }}updateField" href="javascript:;">{{ row.getTitle|raw }}</a>{% noperm %}
                                {{ row.getTitle|raw }}{% endperm %}
                                <p class="help-block">{% lang product_sku = 'Mã' %}: {{ row.getSku }}</p>
                                <div class="btn-actions btn-group">
                                    {% hasperm 'product/edit' %}
                                    {% if SETTING.s('product_moderate') %}
                                        {% if row.getIsApproved == 20 %}
                                            <a title="Disapprove this product" class="btn btn-default" href="{{ MODULE_URL }}disapprove/{{ row.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}{{ REQUEST.vs(1) != 'index' ? '&back=' ~ REQUEST.vs() }}"><i class="fa fa-check"></i></a>
                                            
                                        {% else %}
                                            <a title="Approve this product" class="btn btn-info" href="{{ MODULE_URL }}approve/{{ row.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}{{ REQUEST.vs(1) != 'index' ? '&back=' ~ REQUEST.vs() }}"><i class="fa fa-check"></i></a>
                                            {% endif %}
                                        {% if row.getIsApproved != 10 %}
                                            <a title="Ban this product" class="btn btn-danger" href="{{ MODULE_URL }}ban/{{ row.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}{{ REQUEST.vs(1) != 'index' ? '&back=' ~ REQUEST.vs() }}"><i class="fa fa-ban"></i></a>
                                        {% else %}<a title="Unban this product" class="btn btn-default" href="{{ MODULE_URL }}unban/{{ row.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}{{ REQUEST.vs(1) != 'index' ? '&back=' ~ REQUEST.vs() }}"><i class="fa fa-ban"></i></a>{% endif %}
                                    {% endif %}
                                    <a class="btn btn-info" href="{{ MODULE_URL }}edit/{{ row.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}{{ REQUEST.vs(1) != 'index' ? '&back=' ~ REQUEST.vs() }}">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    {% endperm %}
                                    {% hasperm 'product/delete' %}
                                    <a class="btn btn-danger" data-url="{{ MODULE_URL }}delete/{{ row.getId }}" data-id="{{ row.getId }}" data-title="{{ row.getTitle }}" data-toggle="modal" data-target="#modal-confirm" href="#" data-confirm-title="{% lang product_delete_confirm_title = 'Bạn có chắc muốn xoá sản phẩm này' %}" data-message="{% lang product_delete_message = 'Toàn bộ dữ liệu sản phẩm sẽ bị xoá ngoại trừ tên, mã & các lịch sử thay đổi giá để lưu trong dữ liệu thống kê.' %}">
                                        <i class="fa fa-close"></i>
                                    </a>
                                    {% endperm %}
                                </div>
                            </td>
                            {% if SETTING.s(REQUEST.vs(0) ~ '_show_price', 1) %}<td>{% lang product_currency_default = 'đ' %} {{ row.getPrice|number_format(2) }}</td>{% endif %}
                            {% if SETTING.s(REQUEST.vs(0) ~ '_show_type', 0) %}<td>{{ row.getTypeName }}</td>{% endif %}
                            {% if SETTING.s(REQUEST.vs(0) ~ '_show_categories', 1) %}
                                <td>
                                    {% for category in row.getParents %}
                                    {% if loop.index == 5 %}<a title="{% lang product_categories_view_more = 'Xem thêm danh mục' %}" data-target="#more-categories-{{ row.getId }}" class="btn-more-categories label label-default"><i class="fa fa-plus"></i></a> <div id="more-categories-{{ row.getId }}" class="more-categories">{% endif %}
                                        <a href="{{ MODULE_URL }}&categories[]={{ category.getId }}">
                                            <span class="label label-{{ REQUEST.get('category') == category.getId ? 'primary' : 'default' }}">{{ category.getTitle }}</span>
                                        </a>
                                    {% if loop.last and row.getParents|length > 4 %}</div>{% endif %}
                                    {% endfor %}
                                </td>
                            {% endif %}
                            {% hasperm 'nolock' 'product/edit' %}
                                {% if SETTING.s(REQUEST.vs(0) ~ '_show_order', 1) %}
                                <td>
                                    <input name="chkOrder[]" type="text" class="form-control" value="{{ row.getOrder }}" />
                                    <input name="hdId[]" type="hidden" class="form-control" value="{{ row.getId }}" />
                                </td>
                                {% endif %}
                                <td><a class="vs-status" data-id="{{ row.getId }}" data-status={{ row.getStatus?'true':'false' }} href="#" title="{% if row.getStatus %}{% lang global_btn_status_enable = 'Trạng thái đang được bật, bấm vào đây để TẮT' %}{% else %}{% lang global_btn_status_disable = 'Trạng thái đang được tắt, bấm vào đây để BẬT' %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ row.getStatus?'on':'off' }}"></i></a></td>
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
{% hasperm 'full' %}
{% include 'Path/reset.modal.tpl' %}
{% endperm %}
{% include 'partials/modal.confirm.tpl' %}
{% include 'partials/editable.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script>
$vsAdmin.initCheckAll('#form_multi_update_products', '#chkAllProducts', '.chkProduct');

var callbackProductMultiDelete = function() {
    $('#product-multi-delete').val(1);
    $('#form_multi_update_products').submit();
};
$(document).ready(function() {
    $("#sticker").sticky({topSpacing: 60, zIndex: 999, wrapperClassName: 'product-index-sticky'});
    $('.btn-more-categories').click(function() {
        var $i = $(this).find('i');

        $('.more-categories').hide();
        if($i.hasClass('fa-plus')) {
            $($(this).data('target')).show('slow');
            $i.addClass('fa-minus').removeClass('fa-plus');
        } else $i.addClass('fa-plus').removeClass('fa-minus');
    });
});
</script>
{% endblock custom_js %}
