{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block header %}{% lang article_header = 'Quản lý Bài viết' %}{% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="box box-info">
        <div class="box-header with-border">
            <form action="{{ MODULE_URL }}search" method="post">
            <div class="row">
                <div class="col-md-3"><i class="fa fa-search text-light-blue"></i>
                <h3 class="box-title">
                    {% lang article_search_title = 'Tìm kiếm' %}
                </h3>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-sm-6">
                    <input id="search_title" name="search_title" type="text" class="form-control" placeholder="{% lang noedit article_search_title_placeholder = 'Nhập vào tiêu đề' %}" />
                </div>
                <div class="col-sm-2">
                    <button type="submit" class="btn btn-primary">
                    {% lang article_search = 'Tìm' %}
                    </button>
                </div>
            </div>
            </div>
        </div>
            </form>
        </div>
    </div>
    <form action="{{ MODULE_URL }}MultiUpdate" method="post">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang article_list = 'Danh sách Bài viết' %}</h3>
            <div class="pull-right">
                <a href="{{ MODULE_URL }}create" class="btn btn-info">
                    {% lang article_btn_create = "Thêm mới" %}
                </a>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <table id="treetable" class="table table-responsive table-hover table-striped">
                <tr>
                    {% hasperm 'article/edit' %}
                    <th style="width: 20px"><hasperm><input name="chkAll" class="minimal" type="checkbox"></hasperm></th>
                    {% endperm %}
                    <th>ID</th>
                    <th>{% lang article_title = 'Tiêu đề' %}</th>
                    {% hasperm 'article/edit' %}
                    <th style="width: 80px"><hasperm>{% lang article_status = 'Trạng thái' %}</hasperm></th>
                    <th style="width: 40px"><hasperm>{% lang article_edit = 'Sửa' %}</hasperm></th>
                    {% endperm %}
                    {% hasperm 'article/delete' %}
                    <th style="width: 40px"><hasperm>{% lang article_delete = 'Xoá' %}</hasperm></th>
                    {% endperm %}
                </tr>
                {% for key, row in list %}
                    <tr>
                        {% hasperm nolock 'article/edit' %}
                        <td>
                            <hasperm>
                            <input name="chkId[]" class="minimal chk_file_types_item" type="checkbox" value="{{ row.getId }}">
                            </hasperm>
                        </td>
                        {% endperm %}
                        <td>{{ row.getId }}</td>
                        <td><a id="articles_title" class="editableText" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getTitle }}" data-url="{{ MODULE_URL }}updateField" href="javascript:void(0);">{{ row.getTitle }}</a></td>
                        {% hasperm 'nolock' 'article/edit' %}
                        <td id="td-{{ row.getId }}">
                            {% if row.getStatus %}
                            <a href="javascript:setStatus({{ row.getId }},'disable')" title="{% lang noedit global_btn_active = 'Trạng thái đang bật, bấm vào đây để TẮT' %}"><i class="fa fa-2x fa-toggle-on"></i></a>
                            {% else %}
                            <a href="javascript:setStatus({{ row.getId }},'enable')" title="{% lang noedit global_btn_disable = 'Trạng thái đang tắt, bấm vào đây để BẬT' %}"><i class="fa fa-2x fa-toggle-off"></i></a>
                            {% endif %}
                        </td>
                        <td><a href="{{ MODULE_URL }}edit/{{ row.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                        {% endperm %}
                        {% hasperm 'nolock' 'article/delete' %}
                        <td><a data-objact="delete" data-objname="{{ row.getTitle }}" data-objid="{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                        {% endperm %}
                    </tr>
                {% endfor %}
            </table>
        </div>
        <!-- /.box-body -->
        <div class="box-footer">
            {% hasperm 'article/edit' %}
            <hasperm>
            <div class="btn-group">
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
{% include 'Tag/taginput_js.tpl' %}
{% include 'partials/rte.tpl' %}
{% include 'partials/filer.tpl' %}
{% include 'partials/setStatus.tpl' %}
{% include 'partials/editable.tpl' %}
{% include 'partials/confirm.tpl' %}
{% if not edit %}
{% include 'partials/slug.tpl' %}
{% endif %}
<script type="text/javascript">
jQuery(function ($) {
    $(document).ready(function() {
        checkAll();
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
    });
});

</script>
{% endblock custom_js %}
