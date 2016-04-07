{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block header %}{% lang products_header = 'Quản lý Sản phẩm' %}{% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="box box-info">
        <div class="box-header with-border">
            <form action="{{ MODULE_URL }}search" method="post">
            <div class="row">
                <div class="col-md-3"><i class="fa fa-search text-light-blue"></i>
                <h3 class="box-title">
                    {% lang noedit products_search_title = 'Tìm kiếm' %}
                </h3>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-sm-6">
                    <input id="search_title" name="search_title" type="text" class="form-control" placeholder="{% lang noedit products_search_title_placeholder = 'Nhập vào tiêu đề' %}" />
                </div>
                <div class="col-sm-2">
                    <button type="submit" class="btn btn-primary">
                    {% lang products_search = 'Tìm' %}
                    </button>
                </div>
            </div>
            </div>
            </form>
           
        </div>
            
        
    </div>
    
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang products_list = 'Danh sách Sản phẩm' %}</h3>
            <div class="pull-right">
                <button data-toggle="modal" data-target="#frm-project" class="btn btn-default" title="{% lang products_add = 'Thêm' %}"><i class="fa fa-plus"></i></button>
            </div>
        </div>
        <!-- /.box-header -->
        <form action="{{ MODULE_URL }}MultiUpdate" method="post">
        <div class="box-body table-responsive no-padding">
            <table id="treetable" class="table table-responsive table-hover table-striped">
                <tr>
                    {% hasperm 'product/edit' %}
                    <th style="width: 20px"><hasperm><input name="chkAll" class="minimal" type="checkbox"></hasperm></th>
                    {% endperm %}
                    <th>ID</th>
                    <th>{% lang products_title = 'Tiêu đề' %}</th>
                    {% hasperm 'product/edit' %}
                    <th style="width: 100px"><hasperm>{% lang global_order = 'Thứ tự' %}</hasperm></th>
                    <th style="width: 80px"><hasperm>{% lang products_status = 'Trạng thái' %}</hasperm></th>
                    <th style="width: 40px"><hasperm>{% lang global_file = 'File' %}</hasperm></th>
                    <th style="width: 40px"><hasperm>{% lang products_edit = 'Sửa' %}</hasperm></th>
                    {% endperm %}
                    {% hasperm 'product/delete' %}
                    <th style="width: 40px"><hasperm>{% lang products_delete = 'Xoá' %}</hasperm></th>
                    {% endperm %}
                </tr>
                {% for key, row in list %}
                    <tr>
                        {% hasperm 'nolock' 'product/edit' %}
                        <td>
                            <hasperm>
                            <input name="chkId[]" class="minimal chk_file_types_item" type="checkbox" value="{{ row.getId }}">
                            </hasperm>
                        </td>
                        {% endperm %}
                        <td>{{ row.getId }}</td>
                        <td><a href="#" id="products_title" class="editableText" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getTitle }}" data-url="{{ MODULE_URL }}updateField" href="javascript:;">{{ row.getTitle }}</a></td>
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
                        <td>
                            <hasperm>
                            <a href="{{ REQUEST.r }}file/popup/image/Product/{{ row.getId }}" data-popup="vsbox" data-type="iframe" data-title="{% lang noedit file_list = 'Danh sách file' %}" title="{% lang noedit file_list = 'Danh sách file' %}"><i class="fa fa-2x fa-file-photo-o">&nbsp;</i></a>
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
        </div>
        <!-- /.box-body -->
        <div class="box-footer">
            {% hasperm 'product/edit' %}
            <hasperm>
            <div class="btn-group">
                <button name="action_multi_change_order" class="btn btn-info" type="submit" value="1" title="{% lang noedit global_button_order_title = 'Cập nhật thứ tự' %}"><i class="fa fa-sort-numeric-asc"></i> {% lang global_button_order = 'Sắp xếp' %}</button>
                <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_button_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i> {% lang global_button_delete = 'Xóa' %}</button>
            </div>
            </hasperm>
            {% endperm %}
            {% include 'partials/paging.tpl' %}
        </div>
    </div>
    <!-- /.box -->
    </form>
    </div>
{% endblock %}
{% block custom_js %}
{% include 'partials/rte.tpl' %}
{% include 'partials/filer.tpl' %}
{% include 'partials/confirm.tpl' %}
{% include 'partials/setStatus.tpl' %}
{% include 'partials/editable.tpl' %}
{% include 'Product/form.tpl' %}
{% if not edit %}
{% include 'partials/slug.tpl' %}
{% endif %}
<script type="text/javascript">
jQuery(function ($) {
    $(document).ready(function() {
        checkAll();
        $("#products_price").inputmask({ alias: "numeric"});
        $("#products_discount_price").inputmask({ alias: "numeric"});
        $("#products_stock").inputmask({ alias: "numeric"});
        $("#frm").validate({
            rules: {
                products_title: {
                    required: true
                },
                products_slug: {
                    required: true
                },
                products_categories_id: {
                    required: true
                }
            }
        });
    });
});
</script>
<script type="text/javascript">
$('#frm-project').modal('show');
</script>
{% endblock custom_js %}
