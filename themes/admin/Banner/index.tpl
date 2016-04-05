{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('banner_index_header',"Banner") }} {% endblock %}
{% block body %}
{% hasperm 'banner/add' 'banner/edit' %}
<div class="col-md-6">
    <hasperm>
    <!-- Default box -->
    <div class="box">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not edit %}{% lang banner_create_title = 'Tạo Banner mới' %}
                {% else %}{% lang banner_edit_title = 'Chỉnh sửa Banner: ' %} <b>{{ data.getTitle }}</b>{% endif %}
            </h3>
        </div>
        <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}{% if not edit %}index{%else%}edit{% endif %}" method="post" enctype="multipart/form-data">
            <div class="box-body">
                <div class="form-group">
                    <label for="banners_title">{% lang banners_title = 'Tiêu đề' %} <small class="label bg-red">{% lang banners_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class="form-control inputSlug" id="banners_title" name="banners_title" placeholder="" value="{{ data.getTitle }}">
                </div>
                <div class="form-group">
                    <label>{% lang banners_categories_id = 'Danh mục' %} <small class="label bg-red">{% lang banners_required = 'Bắt buộc' %}</small></label>
                    {% set catprefix = 'banners_' %}
                    {% include 'banner/checklist.tpl' %}
                </div>
                <div class="form-group">
                    <label for="banners_content">{% lang products_content = 'Nội dung' %}</label>
                    <textarea rows="3" class="form-control vcms-rte" id="banners_content" name="banners_content" placeholder="">{{ data.getContent }}</textarea>
                </div>
                <div class="form-group">
                    <label for="banners_url">{% lang banners_url = 'URL Banner' %}</label>
                    <input type="text" class="form-control" id="banners_url" name="banners_url" placeholder="" value="{{ data.getUrl }}"/>
                </div>
                <div class="row">
                    <div class="col-xs-4"><label>{% lang banners_status = 'Trạng thái' %}</label>
                        <div class="checkbox">
                            <input type="checkbox" id="banners_status" name="banners_status" class="minimal" value="1" {% if not data or data.getStatus %} checked {% endif %}> {% lang banners_active = 'Kích hoạt' %}
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.box-body -->
            {% if data.getId %}<input type="hidden" id="banners_id" name="banners_id" value="{{ data.getId }}" />{% endif %}
            {% if categoryData.getId %}<input type="hidden" id="category_data_id" name="category_data_id" value="{{ categoryData.getId }}" />{% endif %}
            <div class="box-footer">
                <button type="submit" class="btn btn-primary">{% lang banners_save = 'Lưu' %}</button>
                <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL }}'">{% lang banners_cancel = 'Bỏ qua' %}</button>
            </div>
            <!-- /.box-footer-->
        </form>
    </div>
    <!-- /.box -->
    </hasperm>
</div>
{% endperm %}
<div class="col-md-6">
    <form action="{{ MODULE_URL }}MultiUpdate" method="post">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang banners_list = 'Danh sách Banner' %}</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <table id="treetable" class="table table-responsive table-hover table-striped">
                <tr>
                    {% hasperm 'banner/edit' %}
                    <th style="width: 20px"><hasperm><input name="chkAll" class="minimal" type="checkbox"></hasperm></th>
                    {% endperm %}
                    <th>ID</th>
                    <th>{% lang banners_title = 'Tiêu đề' %}</th>
                    {% hasperm 'banner/edit' %}
                    <th style="width: 100px"><hasperm>{% lang global_order = 'Thứ tự' %}</hasperm></th>
                    <th style="width: 80px"><hasperm>{% lang banners_status = 'Trạng thái' %}</hasperm></th>
                    <th style="width: 40px"><hasperm>{% lang global_file = 'File' %}</hasperm></th>
                    <th style="width: 40px"><hasperm>{% lang banners_edit = 'Sửa' %}</hasperm></th>
                    {% endperm %}
                    {% hasperm 'banner/delete' %}
                    <th style="width: 40px"><hasperm>{% lang banners_delete = 'Xoá' %}</hasperm></th>
                    {% endperm %}
                </tr>
                {% for key, row in list %}
                    <tr>
                        {% hasperm 'nolock' 'banner/edit' %}
                        <td>
                            <hasperm>
                            <input name="chkId[]" class="minimal chk_file_types_item" type="checkbox" value="{{ row.getId }}">
                            </hasperm>
                        </td>
                        {% endperm %}
                        <td>{{ row.getId }}</td>
                        <td><a href="#" id="products_title" class="editableText" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getTitle }}" data-url="{{ MODULE_URL }}updateField" href="javascript:;">{{ row.getTitle }}</a></td>
                        {% hasperm 'nolock' 'banner/edit' %}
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
                            <a href="{{ REQUEST.r }}file/popup/image/Banner/{{ row.getId }}" data-popup="vsbox" data-type="iframe" data-title="{% lang noedit file_list = 'Danh sách file' %}" title="{% lang noedit file_list = 'Danh sách file' %}"><i class="fa fa-2x fa-file-photo-o">&nbsp;</i></a>
                            </hasperm>
                        </td>
                        <td><hasperm><a href="{{ MODULE_URL }}edit/{{ row.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></hasperm></td>
                        {% endperm %}
                        {% hasperm 'nolock' 'banner/delete' %}
                        <td><hasperm><a data-objact="delete" data-objname="{{ row.getTitle }}" data-objid="{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></hasperm></td>
                        {% endperm %}
                    </tr>
                {% endfor %}
            </table>
        </div>
        <!-- /.box-body -->
        <div class="box-footer">
            {% hasperm 'banner/edit' %}
            <hasperm>
            <div class="btn-group">
                <button name="action_multi_change_order" class="btn btn-info" type="submit" value="1" title="{% lang noedit global_button_order_title = 'Cập nhật thứ tự' %}"><i class="fa fa-sort-numeric-asc"></i> {% lang global_button_order = 'Sắp xếp' %}</button>
                <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_button_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i> {% lang global_button_delete = 'Xóa' %}</button>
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
{% include 'partials/filer.tpl' %}
{% include 'partials/confirm.tpl' %}
{% include 'partials/setStatus.tpl' %}
{% include 'partials/editable.tpl' %}
{% if not edit %}
{% include 'partials/slug.tpl' %}
{% endif %}

{% endblock custom_js %}
