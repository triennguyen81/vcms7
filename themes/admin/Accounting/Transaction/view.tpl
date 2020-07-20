{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap-daterangepicker/daterangepicker.css">
<link rel="stylesheet" href="{{ ADMIN_THEME_URL }}assets/css/erp.css">
{% endblock %}
{% block header %}{% lang accounting_view_header = 'Thống kê giao dịch' %}{% endblock %}
{% block body %}
<div class="col-lg-12" style="max-width: 1200px;">
    <div class="box box-info">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue text-light-red"></i>
            <h3 class="box-title">{% lang accounting_account = 'Tài khoản giao dịch' %}: {{ accounting.getTitle }}</h3>
            <p class="help-block inline">
                - {% lang accounting_current_balance = 'Số dư hiện tại' %}: <b>{{ accounting.currency.getSymbol }} {{ accounting.getBalance|number_format(2) }}</b>
                - {% lang accounting_total_transaction = 'Tổng số giao dịch' %}: <b>{{ transactions|length }}</b>
            </p>
            <div class="pull-right btn-group">
                <a href="{{ MODULE_URL }}" class="btn btn-default"><i class="fa fa-reply"></i> {% lang global_back = 'Quay lại' %}</a>
                <a title="{% lang accounting_transaction_btn_create_title = 'Thêm giao dịch mới cho tài khoản này' %}" href="{{ MODULE_URL }}transaction/create/{{ accounting.getId }}" class="btn btn-primary"><i class="fa fa-plus"></i> {% lang global_btn_create = 'Thêm mới' %}</a>
                {% hasperm 'accounting/lock' %}
                <a data-toggle="modal" data-target="#modal-accounting-lock" href="#" title="{% lang accounting_lock_title = 'Khoá sổ quỹ' %}" data-url="{{ MODULE_URL }}lock/{{ accounting.getId }}" class="btn btn-primary"><i class="fa fa-lock"></i> {% lang accounting_btn_lock = 'Khoá sổ' %}</a>
                {% endperm %}
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            <div class="col-md-12">
                {% include 'Accounting/Transaction/view.filter.tpl' %}
                <div class="table-responsive">
                    <table class="vs-table vs-table-bordered table table-hover table-striped">
                        <thead>
                            <tr>
                                <th style="width: 80px">{% lang accounting_transaction_header_date = 'Ngày' %}</th>
                                {% if not accounting.getId %}<th style="width: 120px">{% lang accounting_transaction_account = 'Tài khoản' %}</th>{% endif %}
                                <th style="width: 100px">{% lang accounting_transaction_header_number = 'Số giao dịch' %}</th>
                                <th>{% lang accounting_transaction_header_category = 'Hạng mục' %}</th>
                                <th>{% lang accounting_transaction_header_description = 'Diễn giải' %}</th>
                                <th style="width: 110px" nowrap>{% lang accounting_transaction_header_deposit = 'Thu' %}</th>
                                <th style="width: 110px" nowrap>{% lang accounting_transaction_header_withdraw = 'Chi' %}</th>
                                <th style="width: 110px" nowrap>{% lang accounting_transaction_header_balance = 'Số dư' %}</th>
                                {% hasperm 'accounting/transaction/edit' %}
                                <th style="width: 50px">{% lang global_header_edit = 'Sửa' %}</th>
                                {% endperm %}
                                {% hasperm 'accounting/transaction/delete' %}
                                <th style="width: 50px">{% lang global_header_delete = 'Xoá' %}</th>
                                {% endperm %}
                            </tr>
                        </thead>
                        <tbody>
                        {% for key, row in transactions %}
                            <tr>
                                <td>{{ row.getDate|date('d/m/Y') }}</td>
                                {% if not accounting.getId %}<td>
                                    <a href="{{ MODULE_URL }}transaction/view/{{ row.getAccountingId }}">{{ accountings[row.getAccountingId].getTitle }}</a>
                                </td>{% endif %}
                                <td align="right">{{ row.getNumber }}</td>
                                <td>{% if row.category.getTitle is not empty %}
                                        {% if row.getDeposit is not empty %}<small class='label bg-green'>
                                        {% else %}<small class='label bg-yellow'>
                                        {% endif %}{{ row.category.getTitle }}</small>
                                    {% endif %}
                                </td>
                                <td>{{ row.getDescription }}</td>
                                <td align="right">{{ accounting.currency.getSymbol }} {{ row.getDeposit|number_format(2) }}</td>
                                <td align="right">{{ accounting.currency.getSymbol }} {{ row.getWithdraw|number_format(2) }}</td>
                                <td align="right">{{ accounting.currency.getSymbol }} {{ row.getBalance|number_format(2) }}</td>
                                {% hasperm 'accounting/transaction/edit' %}
                                <td>
                                {% if row.receipt.getObjectType != 'Order' %}
                                    {% if not row.getLocked or ADMIN.hasPermission('pos/owner') %}
                                    <a href="{{ MODULE_URL }}transaction/edit/{{ row.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a>
                                    {% endif %}
                                {% endif %}
                                </td>
                                {% endperm %}
                                {% hasperm 'accounting/transaction/delete' %}
                                <td>
                                {% if row.receipt.getObjectType != 'Order' %}
                                    {% if not row.getLocked or ADMIN.hasPermission('pos/owner') %}
                                    <a data-title="{{ row.category.getTitle }} - {{ row.getDescription }}" data-url="{{ MODULE_URL }}transaction/delete/{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#" data-confirm-title="{% lang accounting_transaction_delete_confirm_title = 'Bạn có chắc muốn xoá giao dịch này' %}" data-message="{% lang accounting_transaction_delete_message = 'Giao dịch bị xoá sẽ bị loại bỏ khỏi số liệu thống kê và <b>không thể phục hồi sau khi xoá</b>.' %}"><i class="text-red fa fa-2x fa-close">&nbsp;</i></a>
                                    {% endif %}
                                {% endif %}
                                </td>
                                {% endperm %}
                            </tr>
                        {% endfor %}
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan=4>&nbsp;</td>
                                <td align="right"><b>{{ accounting.currency.getSymbol }} {{ accounting.totalDeposit|number_format(2) }}</b></td>
                                <td align="right"><b>{{ accounting.currency.getSymbol }} {{ accounting.totalWithdraw|number_format(2) }}</b></td>
                                <td align="right"><b>{{ accounting.currency.getSymbol }} {{ (transactions is empty?0:accounting.getBalance)|number_format(2) }}</b></td>
                                <td colspan=2>&nbsp;</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div><!-- .box-body -->
    </div><!-- .box -->
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/modal.confirm.tpl' %}
{% include 'Accounting/lock.modal.tpl' %}
{% include 'Accounting/Transaction/view.js.tpl' %}
{% endblock custom_js %}
