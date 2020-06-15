{% extends 'layout.tpl' %}

{% block header %}
    {% lang email_unsubscribes_header_title = 'Quản lý email đã hủy đăng ký' %}
{% endblock %}

{% block custom_css %}{% endblock custom_css %}

{% block body %}
<div class="col-md-12">
    <div class="box box-info">
        <div class="box-header">
            <form action="{{ MODULE_URL }}searchUnsubscribes" method="post">
                <div class="col-md-2">
                    <input name="keyword" type="text" class="form-control" placeholder="{% lang noedit email_search_title_placeholder = 'Nhập vào từ khóa tìm kiếm' %}" value="{{ REQUEST.get('keyword') }}" />
                </div>
                <div class="col-md-10">
                    <button type="submit" class="btn btn-primary btn-search">{% lang email_search_button = 'Tìm kiếm' %}</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="col-md-12">
    <div class="box box-info">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang email_unsubscribes_list = 'Danh sách email đã hủy đăng ký' %}</h3>
        </div>
        <div class="box-body table-responsive">
            <div class="form-group">
                <label>{% lang email_unsubscribes_total = 'Tổng số email đã hủy đăng ký' %}</label>: <span class="label label-info">{{ total }}</span>
            </div>
            <table id="list-emails-subscribed" class="table table-responsive table-hover table-striped">
                <tr>
                    <th>{% lang email_name = 'Tên khách hàng' %}</th>
                    <th>{% lang global_email = 'Email' %}</th>
                    <th>{% lang email_phone = 'Điện thoại' %}</th>
                    <th>{% lang email_unsubscribed_date = 'Ngày hủy đăng ký' %}</th>
                    <th style="width: 50px">{% lang global_delete = 'Xóa' %}</th>
                </tr>
                {% for row in list %}
                    <tr>
                        <td>{{ row.getName }}</td>
                        <td>{{ row.getEmail }}</td>
                        <td>{{ row.getPhone }}</td>
                        <td>{{ row.getCreatedAt|date('d/m/Y - H:i:s') }}</td>
                        <td>
                            <a title="{% lang noedit email_task_btn_delete_hint = 'Xoá tác vụ này' %}" data-url="{{ MODULE_URL }}deleteUnsubscribe/{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a>
                        </td>
                    </tr>
                {% endfor %}
            </table>
        </div><!-- .box-body -->
        <div class="box-footer">
            {% include 'partials/paging.tpl' %}
        </div><!-- .box-footer -->
    </div><!-- .box -->
</div>

{% endblock %}

{% block custom_js %}
{% include 'partials/modal.confirm.tpl' %}
{% endblock custom_js %}
