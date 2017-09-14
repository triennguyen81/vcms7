{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('trademark_index_header',"Thương Hiệu") }} {% endblock %}
{% block body %}
{% hasperm 'trademark/add' 'trademark/edit' %}
<div class="col-md-6">
    <hasperm>
    <!-- Default box -->
    <div class="box">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not edit %}{% lang trademark_create_title = 'Tạo Thương Hiệu mới' %}
                {% else %}{% lang trademark_edit_title = 'Chỉnh sửa Thương Hiệu: ' %} <b>{{ data.getTitle }}</b>{% endif %}
            </h3>
        </div>
        <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}{% if not edit %}index{%else%}edit{% endif %}" method="post" enctype="multipart/form-data">
            <div class="box-body">
                <div class="form-group">
                    <label for="trademarks_title">{% lang trademarks_title = 'Tiêu đề' %} <small class="label bg-red">{% lang trademarks_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class="form-control inputSlug" id="trademarks_title" name="trademarks_title" placeholder="" value="{{ data.getTitle }}">
                </div>
                <div class="form-group">
                            <label for="products_slug">{% lang trademarks_slug = 'SEO link' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                            {{ data.getParentSlug }}<input type="text" class="form-control returnSlug inputSlug" id="trademarks_slug" name="trademarks_slug" placeholder="" value="{{ data.getSlug }}"/>
                </div>
                <div class="form-group">
                    <label for="trademarks_description">{% lang trademarks_description = 'Mô tả' %}</label>
                    <textarea rows="3" class="form-control" id="trademarks_description" name="trademarks_description" placeholder="">{{ data.getDescription }}</textarea>
                </div>
                {% include "File/data.tpl" %}
                <div class="row">
                    <div class="col-xs-4"><label>{% lang trademarks_status = 'Trạng thái' %}</label>
                        <div class="checkbox">
                            <input type="checkbox" id="trademarks_status" name="trademarks_status" class="minimal" value="1" {% if not data or data.getStatus %} checked {% endif %}> {% lang trademarks_active = 'Kích hoạt' %}
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.box-body -->
            {% if data.getId %}<input type="hidden" id="trademarks_id" name="trademarks_id" value="{{ data.getId }}" />{% endif %}
            {% if categoryData.getId %}<input type="hidden" id="category_data_id" name="category_data_id" value="{{ categoryData.getId }}" />{% endif %}
            <div class="box-footer">
                <button type="submit" class="btn btn-primary">{% lang trademarks_save = 'Lưu' %}</button>
                <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL }}'">{% lang trademarks_cancel = 'Bỏ qua' %}</button>
            </div>
            <!-- /.box-footer-->
        </form>
    </div>
    <!-- /.box -->
    </hasperm>
</div>
{% endperm %}
<div class="col-md-6">
    <form action="{{ MODULE_URL }}MultiUpdate" method="post" id="form_multi_update_trademarks">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang banners_list = 'Danh sách Thương Hiệu' %}</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <table id="treetable" class="table table-responsive table-hover table-striped">
                <tr>
                    {% hasperm 'trademark/edit' %}
                    <th style="width: 20px"><hasperm><input name="chkAll" class="minimal" type="checkbox" id="chkAllTrademarks"></hasperm></th>
                    {% endperm %}
                    <th>ID</th>
                    <th>{% lang trademarks_avatar = 'Avatar' %}</th>
                    <th>{% lang trademarks_title = 'Tiêu đề' %}</th>
                    {% hasperm 'trademark/edit' %}
                    <th style="width: 100px"><hasperm>{% lang global_order = 'Thứ tự' %}</hasperm></th>
                    <th style="width: 80px"><hasperm>{% lang banners_status = 'Trạng thái' %}</hasperm></th>
                    <th style="width: 40px"><hasperm>{% lang banners_edit = 'Sửa' %}</hasperm></th>
                    {% endperm %}
                    {% hasperm 'trademark/delete' %}
                    <th style="width: 40px"><hasperm>{% lang trademarks_delete = 'Xoá' %}</hasperm></th>
                    {% endperm %}
                </tr>
                {% for key, row in list %}
                    <tr>
                        {% hasperm 'nolock' 'trademark/edit' %}
                        <td>
                            <hasperm>
                            <input name="chkId[]" class="minimal chk_file_types_item chkTrademark" type="checkbox" value="{{ row.getId }}">
                            </hasperm>
                        </td>
                        {% endperm %}
                        <td>{{ row.getId }}</td>
                        <td>
                            {% if listFilesRepresentative[key].getImageUrl %}
                                <a href="{{ listFilesRepresentative[key].getImageUrl }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ listFilesRepresentative[key].getFileName }}" title="{% lang file_view_image = 'Xem hình đầy đủ' %}">
                                    <img src="{{ listFilesRepresentative[key].getImageThumbUrl(100, 90) }}" alt="{{ listFilesRepresentative[key].getName }}" />
                                </a>
                            {% endif %}
                        </td>
                        <td><a href="#" data-name="title" class="editable-text" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getTitle }}" data-url="{{ MODULE_URL }}updateField" href="javascript:;">{{ row.getTitle }}</a></td>
                        {% hasperm 'nolock' 'trademark/edit' %}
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
                        {% hasperm 'nolock' 'trademark/delete' %}
                        <td><hasperm><a data-objact="delete" data-objname="{{ row.getTitle }}" data-objid="{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></hasperm></td>
                        {% endperm %}
                    </tr>
                {% endfor %}
            </table>
        </div>
        <!-- /.box-body -->
        <div class="box-footer">
            {% hasperm 'trademark/edit' %}
            <hasperm>
            <div class="btn-group">
                <button name="action_multi_change_order" class="btn btn-info" type="submit" value="1" title="{% lang noedit global_btn_order_title = 'Cập nhật thứ tự' %}"><i class="fa fa-sort-numeric-asc"></i> {% lang global_btn_order = 'Sắp xếp' %}</button>
                <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i> {% lang global_btn_delete = 'Xóa' %}</button>
            </div>
            </hasperm>
            {% endperm %}
        </div>
    </div>
    <!-- /.box -->
    </form>
    </div>
{% endblock %}
{% block custom_js %}
{% include 'partials/rte.tpl' %}
{% include 'File/Input/container.js.tpl' %}
{% include 'partials/confirm.tpl' %}
{% include 'partials/setStatus.tpl' %}
{% include 'partials/editable.tpl' %}
{% if not edit %}
{% include 'partials/slug.tpl' %}
{% endif %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript">
jQuery(function ($) {
    $(document).ready(function() {
        $vsAdmin.initCheckAll('#form_multi_update_trademarks', '#chkAllTrademarks', '.chkTrademark');

        $("#frm").validate({
            rules: {
                trademark_title: {
                    required: true
                },
                trademark_slug: {
                    required: true
                }
            }
        });

        $("#sticker").sticky({topSpacing: 60, zIndex: 999});
    });
});

</script>
{% endblock custom_js %}
