{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ ADMIN_THEME_URL }}assets/css/erp.css">
<link rel="stylesheet" href="{{ ADMIN_THEME_URL }}Accounting/assets/css/accounting.css">
{% endblock %}
{% block header %}{% lang accounting_index_header = 'Kế toán' %}{% endblock %}
{% block body %}
<div class="col-lg-12" style="max-width: 800px;">
    <div class="box box-info">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue text-light-red"></i>
            <h3 class="box-title">{% lang accounting_list = 'Danh sách tài khoản' %}</h3>
            <div class="pull-right">
                {% hasperm 'accounting/create' %}
                <a href="{{ MODULE_URL }}create" class="btn btn-info">
                    <i class="fa fa-plus"></i> {% lang accounting_btn_create = 'Tạo tài khoản' %}
                </a>
                {% endperm %}
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            <div class="col-md-12">
                <table class="table dataTable table-responsive table-hover table-striped">
                    <thead>
                        <tr>
                            <th style="width: 50px">ID</th>
                            <th>{% lang accounting_name = 'Tên tài khoản' %}</th>
                            <th class="accounting-list-action" style="width: 100px">{% lang accounting_action = 'Tác vụ' %}</th>
                            <th>{% lang accounting_currency = 'Tiền tệ' %}</th>
                            <th>{% lang accounting_owner = 'Chủ tài khoản' %}</th>
                            <th class="hidden-xs">{% lang accounting_created_at = 'Ngày tạo' %}</th>
                        </tr>
                    </thead>
                    <tbody>
                    {% for key, row in accountings %}
                        <tr>
                            <td>{{ row.getId }}</td>
                            <td>{{ row.getTitle }}
                                <p class="help-block">{{ row.getDescription }}</p>
                                <div class="btn-group accounting-list-action-mobile">
                                    <a href="{{ MODULE_URL }}transaction/create/{{ row.getId }}" class="btn btn-info" title="{% lang accounting_create_transaction = 'Ghi nhận thu/chi cho tài khoản này' %}"><i class="fa fa-exchange"></i></a>
                                    {% hasperm 'accounting/transaction/view' %}
                                    <a href="{{ MODULE_URL }}transaction/view/{{ row.getId }}" class="btn btn-info" title="{% lang accounting_view_transaction = 'Xem giao dịch của tài khoản này' %}"><i class="fa fa-list-alt"></i></a>
                                    {% endperm %}
                                </div>
                            </td>
                            <td class="accounting-list-action btn-group">
                                <a href="{{ MODULE_URL }}transaction/create/{{ row.getId }}" class="btn btn-info" title="{% lang accounting_create_transaction = 'Ghi nhận thu/chi cho tài khoản này' %}"><i class="fa fa-exchange"></i></a>
                                {% hasperm 'accounting/transaction/view' %}
                                <a href="{{ MODULE_URL }}transaction/view/{{ row.getId }}" class="btn btn-info" title="{% lang accounting_view_transaction = 'Xem giao dịch của tài khoản này' %}"><i class="fa fa-list-alt"></i></a>
                                {% endperm %}
                            </td>
                            {# <td>{{ row.currency.getIsoCode }} ({{ row.currency.getSymbol }})
                                <p class="help-block">{{ row.currency.getTitle }}</p>
                            </td>
                            <td>{{ row.owner.getFirstName }} {{ row.owner.getLastName }}</td> #}
                            <td class="hidden-xs">{{ row.getCreatedAt|date('d/m/Y') }}</td>
                        </tr>
                    {% endfor %}
                    </tbody>
                </table>
            </div>
        </div><!-- .box-body -->
    </div><!-- .box -->
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/modal.confirm.tpl' %}
{% endblock custom_js %}
