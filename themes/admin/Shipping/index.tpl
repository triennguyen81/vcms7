{% extends 'layout.tpl' %}
{% block custom_css %}
<style type="text/css">
#sticker, .shipping-index-sticky { float: left; width: 200px; }
#search_title{
    width: 300px
}
.more-categories { display: none; }
</style>
{% endblock custom_css %}
{% block header %}
    {% if REQUEST.vs(1) == 'searching' %}
        {% lang global_searching_header = "Tìm Sản phẩm" %}
    {% else %}
        {% lang global_header = "Quản lý Sản phẩm" %}
    {% endif %}
{% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="box box-info">
        <div class="box-body">
            <form action="{{ MODULE_URL }}search" method="post" class="pull-left form-inline">
                <input id="search_title" name="search" type="text" class="form-control" placeholder="{% lang noedit shipping_search_title_placeholder = 'Nhập vào tiêu đề' %}" value="{{ searchKeyword }}" />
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
        </div><!-- .box-body -->
    </div><!-- .box.box-info -->
    <form id="form_multi_update_shippings" action="{{ MODULE_URL }}MultiUpdate" method="post">
    <div class="box box-info">
        <div class="box-header">
            {% hasperm 'shipping/edit' %}
            <div id="sticker" class="input-group pull-left">
                <span class="input-group-addon">
                    <input id="chkAllShippings" name="chkAll" class="minimal" type="checkbox">
                </span>
                <span class="input-group-btn">
                    <button name="action_multi_change_order" class="btn btn-info" type="submit" value="1" title="{% lang noedit global_btn_order_title = 'Cập nhật thứ tự' %}"><i class="fa fa-sort-numeric-desc"></i></button>
                    <input id="shipping-multi-delete" type="hidden" name="action_multi_delete" value="0"/>
                    <button data-callback='callbackShippingMultiDelete' data-title="{% lang noedit shipping_selected = 'Sản phẩm đã chọn' %}" data-toggle="modal" data-target="#modal-confirm" data-confirm-title="{% lang noedit shipping_multi_delete_confirm_title = 'Bạn có chắc muốn xoá sản phẩm đã chọn' %}" data-message="{% lang noedit shipping_delete_message = 'Toàn bộ dữ liệu sản phẩm sẽ bị xoá ngoại trừ tên và mã, lịch sử thay đổi giá để lưu trong dữ liệu thống kê.' %}" class="btn btn-danger" type="button" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i></button>
                </span>
            </div>
            {% endperm %}
            <div class="btn-group pull-right">
                {% hasperm 'shipping/add' %}
                <a href="{{ MODULE_URL }}add{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}" class="btn btn-primary" title="{% lang shipping_add = 'Thêm sản phẩm' %}">
                    <i class="fa fa-plus"></i> {% lang shipping_add = 'Thêm sản phẩm' %}
                </a>
                {% endperm %}
            </div>

            <div class="clearfix"></div>
        </div><!-- .box-header -->
        <div class="box-body table-responsive no-padding">
            <table id="treetable" class="table table-hover table-striped">
                <thead>
                    <tr>
                        {% hasperm 'shipping/edit' %}
                        <th>&nbsp;</th>
                        {% endperm %}
                        <th><a title="{% lang noedit global_sort = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}&sort=id{{ REQUEST.get('order') == '' ? '&order=desc' }}">ID</a></th>
                        <th><a title="{% lang noedit global_sort = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}&sort=title{{ REQUEST.get('order') == '' ? '&order=desc' }}">{% lang global_title = "Tiêu đề" %}</a></th>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_price', 1) %}<th>{% lang shipping_price = "Giá bán" %}</th>{% endif %}
                        {% hasperm 'shipping/edit' %}
                        <th style="width: 80px"><hasperm>{% lang global_status = "Trạng thái" %}</hasperm></th>
                        <th style="width: 40px"><hasperm>{% lang global_edit = "Sửa" %}</hasperm></th>
                        {% endperm %}
                        {% hasperm 'shipping/delete' %}
                        <th style="width: 40px"><hasperm>{% lang global_delete = "Xoá" %}</hasperm></th>
                        {% endperm %}
                    </tr>
                </thead>
                <tbody>
                    {% for key, row in shippings %}
                        <tr>
                            {% hasperm 'nolock' 'shipping/edit' %}
                            <td>
                                <input name="chkId[]" class="minimal chkShipping" type="checkbox" value="{{ row.getId }}">
                            </td>
                            {% endperm %}
                            <td>{{ row.getId }}</td>
                            <td>
                                {% hasperm 'nolock' 'shipping/edit' %}<a href="#" data-name="title" class="editable-text" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getTitle }}" data-url="{{ MODULE_URL }}updateField" href="javascript:;">{{ row.getTitle }}</a>{% noperm %}
                                {{ row.getTitle }}{% endperm %}
                                <p class="help-block">{% lang shipping_sku = 'Mã' %}: {{ row.getSku }}</p>
                            </td>
                            {% if SETTING.s(REQUEST.vs(0) ~ '_show_price', 1) %}<td>{% lang shipping_currency_default = 'đ' %} {{ row.getPrice|number_format(2) }}</td>{% endif %}
                            {% hasperm 'nolock' 'shipping/edit' %}
                                <td><a class="vs-status" data-id="{{ row.getId }}" data-status={{ row.getStatus?'true':'false' }} href="#" title="{% if row.getStatus %}{% lang global_btn_status_enable = "Trạng thái đang được bật, bấm vào đây để TẮT" %}{% else %}{% lang global_btn_status_disable = "Trạng thái đang được tắt, bấm vào đây để BẬT" %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ row.getStatus?'on':'off' }}"></i></a></td>
                                <td>
                                    <a href="{{ MODULE_URL }}edit/{{ row.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}{{ REQUEST.vs(1) != 'index' ? '&back=' ~ REQUEST.vs() }}">
                                        <i class="fa fa-2x fa-edit">&nbsp;</i>
                                    </a>
                                </td>
                            {% endperm %}
                            {% hasperm 'nolock' 'shipping/delete' %}
                                <td>
                                    <a data-url="{{ MODULE_URL }}delete/{{ row.getId }}" data-id="{{ row.getId }}" data-title="{{ row.getTitle }}" data-toggle="modal" data-target="#modal-confirm" href="#" data-confirm-title="{% lang shipping_delete_confirm_title = 'Bạn có chắc muốn xoá sản phẩm này' %}" data-message="{% lang shipping_delete_message = 'Toàn bộ dữ liệu sản phẩm sẽ bị xoá ngoại trừ tên, mã & các lịch sử thay đổi giá để lưu trong dữ liệu thống kê.' %}">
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
            {% include 'partials/paging.tpl' %}
        </div>
    </div><!-- .box -->
    </form>
</div>
{% endblock %}

{% block custom_js %}
{% include 'partials/confirm.tpl' %}
{% include 'partials/editable.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript">
$vsAdmin.initCheckAll('#form_multi_update_shippings', '#chkAllShippings', '.chkShipping');

var callbackShippingMultiDelete = function() {
    $('#shipping-multi-delete').val(1);
    $('#form_multi_update_shippings').submit();
};
$(document).ready(function() {
    $("#sticker").sticky({topSpacing: 60, zIndex: 999, wrapperClassName: 'shipping-index-sticky'});
});
</script>
{% endblock custom_js %}
