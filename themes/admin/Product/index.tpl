{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block header %}{% lang product_header = 'Quản lý Sản phẩm' %}{% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="box box-info">
        <div class="box-header">
            <form action="{{ MODULE_URL }}search" method="post" class="pull-left form-inline">
                <input id="search_title" name="kw" type="text" class="form-control" placeholder="{% lang noedit products_search_title_placeholder = 'Nhập vào tiêu đề' %}" value="{{ searchKeyword }}" />
                <select name="cate" class="form-control">
                {% for row in categories %}
                    {% set listyle = row.getLevel > 0 ? ' style="padding-left: ' ~ (row.getLevel*19) ~ 'px;"' %}
                    <option value="{{ row.getId }}"{{ listyle | raw }}{{ REQUEST.get('cate') ==  row.getId ? ' checked="checked"' }}>
                        {{ row.getCategoryTitle(0, '') }}
                    </option>
                {% endfor %}
                </select>
                <div class="input-group">
                    <span class="input-group-btn">
                        <button type="submit" class="btn btn-default">
                            <i class="fa fa-search"></i> {% lang global_search = 'Tìm' %}
                        </button>
                    </span>
                </div>
                <div class="btn-group">
                    <button class="btn btn-info dropdown-toggle" data-toggle="dropdown">
                        {% lang global_view = 'Hiển thị' %} <span class="caret"></span>
                    </button>
                    <ul class="dropdown-menu">
                        <li>
                            <a href="{{ REQUEST.r }}">10 sản phẩm / trang</a>
                        </li>
                        <li>
                            <a href="#">20 sản phẩm / trang</a>
                        </li>
                        <li>
                            <a href="#">50 sản phẩm / trang</a>
                        </li>
                        <li>
                            <a href="#">100 sản phẩm / trang</a>
                        </li>
                    </ul>
                </div>
            </form>

            <div class="pull-right">
                <a href="{{ MODULE_URL }}add" class="btn btn-primary" title="{% lang product_add = 'Thêm sản phẩm' %}">
                    <i class="fa fa-plus"></i> {% lang product_add = 'Thêm sản phẩm' %}
                </a>
            </div>

            <div class="clearfix"></div>
        </div><!-- .box-header -->
        <form id="form_multi_update_products" action="{{ MODULE_URL }}MultiUpdate" method="post">
        <div class="box-body table-responsive no-padding">
            <table id="treetable" class="table table-hover">
                <tr>
                    {% hasperm 'product/edit' %}
                    <th style="width: 120px">
                        <hasperm>
                            <div id="sticker" class="input-group">
                                <span class="input-group-addon">
                                    <input id="chkAllProducts" name="chkAll" class="minimal" type="checkbox">
                                </span>
                                <span class="input-group-btn">
                                    <button name="action_multi_change_order" class="btn btn-info" type="submit" value="1" title="{% lang noedit global_button_order_title = 'Cập nhật thứ tự' %}"><i class="fa fa-save"></i></button>
                                    <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_button_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i></button>
                                </span>
                            </div>
                        </hasperm>
                    </th>
                    {% endperm %}
                    <th>ID</th>
                    <th>{% lang product_title = 'Tiêu đề' %}</th>
                    <th>{% lang global_image = 'Hình ảnh' %}</th>
                    {% hasperm 'product/edit' %}
                    <th style="width: 100px"><hasperm>{% lang global_order = 'Thứ tự' %}</hasperm></th>
                    <th style="width: 80px"><hasperm>{% lang product_status = 'Trạng thái' %}</hasperm></th>
                    <th style="width: 40px"><hasperm>{% lang product_edit = 'Sửa' %}</hasperm></th>
                    {% endperm %}
                    {% hasperm 'product/delete' %}
                    <th style="width: 40px"><hasperm>{% lang product_delete = 'Xoá' %}</hasperm></th>
                    {% endperm %}
                </tr>
                {% for key, row in list %}
                    <tr>
                        {% hasperm 'nolock' 'product/edit' %}
                        <td>
                            <hasperm>
                                <input name="chkId[]" class="minimal chkProduct" type="checkbox" value="{{ row.getId }}">
                            </hasperm>
                        </td>
                        {% endperm %}
                        <td>{{ row.getId }}</td>
                        <td><a href="#" id="products_title" class="editableText" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getTitle }}" data-url="{{ MODULE_URL }}updateField" href="javascript:;">{{ row.getTitle }}</a></td>
                        <td>
                            {% if listFiles[key].getImageUrl %}
                                <a href="{{ listFiles[key].getImageUrl }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ listFiles[key].getFileName }}" title="{% lang file_view_image = 'Xem hình đầy đủ' %}">
                                    <img src="{{ listFiles[key].getImageThumbUrl(100, 90) }}" alt="{{ listFiles[key].getName }}" />
                                </a>
                            {% endif %}
                        </td>
                        {% hasperm 'nolock' 'product/edit' %}
                        <td>
                            <hasperm>
                            <input name="chkOrder[]" type="text" class="form-control" value="{{ row.getOrder }}" />
                            <input name="hdId[]" type="hidden" class="form-control" value="{{ row.getId }}" />
                            </hasperm>
                        </td>
                        <td id="td-{{ row.getId }}">
                            <hasperm>
                            {% if row.getStatus %}
                            <a href="javascript:setStatus({{ row.getId }},'disable')" title="{% lang noedit global_btn_active = 'Trạng thái đang bật, bấm vào đây để TẮT' %}"><i class="fa fa-2x fa-toggle-on"></i></a>
                            {% else %}
                            <a href="javascript:setStatus({{ row.getId }},'enable')" title="{% lang noedit global_btn_disable = 'Trạng thái đang tắt, bấm vào đây để BẬT' %}"><i class="fa fa-2x fa-toggle-off"></i></a>
                            {% endif %}
                            </hasperm>
                        </td>
                        <td><hasperm><a href="{{ MODULE_URL }}edit/{{ row.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></hasperm></td>
                        {% endperm %}
                        {% hasperm 'nolock' 'product/delete' %}
                        <td><hasperm><a data-objact="delete" data-objname="{{ row.getTitle }}" data-objid="{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></hasperm></td>
                        {% endperm %}
                    </tr>
                {% endfor %}
            </table>
        </div><!-- .box-body -->
        </form>
        <div class="box-footer">
            {% hasperm 'product/edit' %}
            <hasperm>
            {#<div class="btn-group">
                <button name="action_multi_change_order" class="btn btn-info" type="submit" value="1" title="{% lang noedit global_button_order_title = 'Cập nhật thứ tự' %}"><i class="fa fa-sort-numeric-desc"></i> {% lang global_button_order = 'Sắp xếp' %}</button>
                <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_button_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i> {% lang global_button_delete = 'Xóa' %}</button>
            </div>#}
            </hasperm>
            {% endperm %}
            {% include 'partials/paging.tpl' %}
        </div>
    </div><!-- .box -->
    </div>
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
    });
});
</script>
{% endblock custom_js %}
