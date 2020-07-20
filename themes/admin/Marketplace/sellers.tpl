{% extends 'layout.tpl' %}

{% block header %}
Người bán hàng
{% endblock %}

{% block body %}
{# <div class="col-md-12">
    <div class="box collapsed-box">
        <div class="box-header">
            <i class="fa fa-filter text-light-blue"></i>
            <h3 class="box-title">{% lang global_filter = 'Bộ lọc' %}</h3>

            <div class="btn-group btn-group-xs pull-right">
                <button class="btn btn-default" data-widget="collapse"><i class="fa fa-minus"></i></button>
            </div>
        </div>
        <div class="box-body">
            {% include 'Seller/search.form.tpl' %}
        </div>
    </div>
</div> #}

<div class="col-md-12">
    <form id="frm-seller-list" action="{{ MODULE_URL }}MultiUpdate" method="post">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang marketplace_seller_list = 'Danh sách sellers' %}</h3>
            <div class="pull-right">
                {# <a href="{{ MODULE_URL }}add" class="btn btn-primary"><i class="fa fa-plus"></i> {% lang marketplace_seller_add = 'Thêm seller' %}</a> #}
            </div>
        </div>
        <div class="box-body table-responsive no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th style="width: 20px"><input id="chkAllSellers" name="chkAllSellers" class="minimal" type="checkbox"></th>
                    <th>{% lang marketplace_seller_name = 'Tên brand/shop' %}</th>
                    <th>{% lang marketplace_seller_short_name = 'Thành viên' %}</th>
                    <th>Email</th>
                    <th>{% lang marketplace_seller_phone = 'Điện thoại' %}</th>
                    <th style="width: 80px">{% lang marketplace_seller_status = 'Trạng thái' %}</th>
                    <th style="width: 100px">{% lang global_action = 'Tác vụ' %}</th>
                </tr>
                {% for row in sellers %}
                {% set user = users[row.getUserId] %}
                <tr>
                    <td>
                        <input name="chkId[]" class="minimal chkSeller" type="checkbox" value="{{ row.getId }}">
                    </td>
                    <td><b>{{ row.getName }}</b></td>
                    <td>{{ user.getName }}</td>
                    <td>{{ user.getEmail }}</td>
                    <td>{{ user.getPhone }}</td>
                    <td><a class="vs-status" data-id="{{ row.getId }}" data-status={{ row.getStatus?'true':'false' }} href="#" title="{% if row.getStatus %}{% lang global_btn_status_enable = 'Trạng thái đang được bật, bấm vào đây để TẮT' %}{% else %}{% lang global_btn_status_disable = 'Trạng thái đang được tắt, bấm vào đây để BẬT' %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ row.getStatus?'on':'off' }}"></i></a></td>
                    <td class="btn-group">
                        <a class="btn btn-info" href="{{ MODULE_URL }}edit/{{ row.getId }}"><i class="fa fa-edit"></i></a>
                        <a class="btn btn-danger" data-url="{{ MODULE_URL }}delete/{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="fa fa-close"></i></a>
                    </td>
                </tr>
                {% endfor %}
            </table>
        </div><!-- .box-body -->
        <div class="box-footer">
            <div class="btn-group">
                <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i> {% lang global_btn_delete = 'Xóa' %}</button>
            </div>
            {% include 'partials/paging.tpl' %}
        </div>
    </div><!-- .box-info -->
    </form>
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/modal.confirm.tpl' %}
<script>
$vsAdmin.initCheckAll('#frm-seller-list','#chkAllSellers', '.chkSeller');
</script>
{% endblock %}