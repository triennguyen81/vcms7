{% extends 'layout.tpl' %}

{% block custom_css %}{% endblock %}

{% block header %}{% lang business_index_header = "Doanh nghiệp/Chi nhánh/Văn phòng" %} {% endblock %}

{% block body %}
<div class="col-md-12">
    <div class="box collapsed-box">
        <div class="box-header">
            <i class="fa fa-filter text-light-blue"></i>
            <h3 class="box-title">{% lang business_filter = 'Bộ lọc' %}</h3>

            <div class="btn-group btn-group-xs pull-right">
                <button class="btn btn-default" data-widget="collapse"><i class="fa fa-minus"></i></button>
            </div>
        </div>
        <div class="box-body">
            {% include 'Business/search.form.tpl' %}
        </div>
    </div>
</div>

<div class="col-md-12">
    <form id="frm-business-list" action="{{ MODULE_URL }}MultiUpdate" method="post">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang business_current_list = "Danh sách doanh nghiệp" %}</h3>
            <div class="pull-right">
                <a href="{{ MODULE_URL }}add" class="btn btn-primary"><i class="fa fa-plus"></i> {% lang business_add = 'Thêm doanh nghiệp' %}</a>
            </div>
        </div>
        <div class="box-body table-responsive no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th style="width: 20px"><input id="chkAllBusinesses" name="chkAllBusinesses" class="minimal" type="checkbox"></th>
                    <th>{% lang business_name = "Tên doanh nghiệp" %}</th>
                    <th>{% lang business_short_name = "Tên viết tắt" %}</th>
                    <th>Email</th>
                    <th>{% lang business_phone = "Điện thoại" %}</th>
                    <th style="width: 100px">
                        <a title="{% lang noedit global_sort = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}index&sort=order{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                            {% lang global_order = 'Thứ tự' %}
                        </a>
                    </th>
                    <th style="width: 80px">{% lang business_status = "Trạng thái" %}</th>
                    <th style="width: 40px">{% lang business_edit_action = "Sửa" %}</th>
                    <th style="width: 40px">{% lang business_delete_action = "Xoá" %}</th>
                </tr>
                {% for row in items %}
                <tr>
                    <td>
                        <input name="chkId[]" class="minimal chkBusiness" type="checkbox" value="{{ row.getId }}">
                    </td>
                    <td><b>{{ row.getName }}</b></td>
                    <td>{{ row.getShortName }}</td>
                    <td>{{ row.getEmail }}</td>
                    <td>{{ row.getPhone }}</td>
                    <td>
                        <input tabindex="{{ loop.index}}" name="chkOrder[]" type="text" class="form-control" value="{{ row.getOrder }}" />
                        <input name="hdId[]" type="hidden" class="form-control" value="{{ row.getId }}" />
                    </td>
                    <td><a class="vs-status" data-id="{{ row.getId }}" data-status={{ row.getStatus?'true':'false' }} href="#" title="{% if row.getStatus %}{% lang global_btn_status_enable = 'Trạng thái đang được bật, bấm vào đây để TẮT' %}{% else %}{% lang global_btn_status_disable = 'Trạng thái đang được tắt, bấm vào đây để BẬT' %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ row.getStatus?'on':'off' }}"></i></a></td>
                    <td><a href="{{ MODULE_URL }}edit/{{ row.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                    <td><a data-objact="delete" data-objname="{{ row.getTitle }}" data-objid="{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                </tr>
                {% endfor %}
            </table>
        </div><!-- .box-body -->
        <div class="box-footer">
            <div class="btn-group">
                <button name="action_multi_change_order" class="btn btn-info btn-multi" type="submit" value="1" title="{% lang noedit global_btn_order_title = 'Cập nhật thứ tự' %}"><i class="fa fa-sort-numeric-desc"></i></button>
                <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_btn_delete_title = "Xóa hết các mục đã chọn" %}"><i class="fa fa-remove"></i> {% lang global_btn_delete = "Xóa" %}</button>
            </div>
            {% include 'partials/paging.tpl' %}
        </div>
    </div><!-- .box-info -->
    </form>
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
<script type="text/javascript">
$vsAdmin.initCheckAll('#frm-business-list','#chkAllBusinesses', '.chkBusiness');
</script>
{% endblock %}
