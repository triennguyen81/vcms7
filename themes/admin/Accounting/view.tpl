{% extends 'layout.tpl' %}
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
            <div class="box-tools">
                <a title="{% lang accounting_transaction_btn_create_title = 'Thêm giao dịch mới cho tài khoản này' %}" href="{{ MODULE_URL }}transaction/{{ accounting.getId }}" class="btn btn-primary"><i class="fa fa-plus"></i> {% lang global_btn_create = 'Thêm mới' %}</a>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <div class="col-md-12">
                <form action="{{ MODULE_URL }}view/{{ accounting.getId }}" method="post">
                <div class="row">
                    <div class="col-lg-2 form-group">
                        <label>{% lang accounting_account = 'Tài khoản' %}</label>
                        <select id="accounting-account" class="vs-select form-control">
                            {% for account in accountings %}
                            <option value="{{ account.getId }}" {{ account.getId==accounting.getId?' selected':'' }}>{{ account.getTitle }}</option>
                            {% endfor %}
                        </select>
                    </div>
                    <div id="accounting-date-range">
                        <div class="col-lg-2 form-group">
                            <label>{% lang accounting_view_transaction_from = 'Từ ngày' %}</label>
                            <div class="input-group">
                                <div class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </div>
                               <input name="from" value="{{ dateFrom }}" class="date-picker form-control" type="text" placeholder="{% lang noedit accounting_transaction_date_today = "Hôm nay" %}" />
                            </div>
                        </div>
                        <div class="col-lg-2 form-group">
                            <label>{% lang accounting_view_transaction_to = 'Đến ngày' %}</label>
                            <div class="input-group">
                                <div class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </div>
                               <input name="to" value="{{ dateTo }}" type="text" placeholder="{% lang noedit accounting_transaction_date_today = "Hôm nay" %}" class="date-picker form-control" name="date" />
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 form-group">
                        <label>{% lang accounting_transaction_type = 'Loại giao dịch' %}</label>
                        <select id="transaction-type" name="transaction_type" class="vs-select form-control">
                            <option value="">{% lang global_all = 'Tất cả' %}</option>
                            {% for key, text in constant('VSAccountingTransactionType::TYPE') %}
                            <option value="{{ key }}"{{ key==REQUEST.get('transaction_type')?' selected':'' }}>{{ LANG.t('accounting_transaction_type_'~key, text) }}</option>
                            {% endfor %}
                        </select>
                    </div>
                    <div class="col-lg-2 form-group">
                        <label>{% lang accounting_transaction_category = 'Hạng mục' %}</label>
                        <select id="transaction-category" name="category_id" class="vs-select form-control">
                            <option value="">{% lang global_all = 'Tất cả' %}</option>
                            {% for categoryId, category in categories %}
                            <option value="{{ categoryId }}"{{ categoryId==REQUEST.get('category_id')?' selected':'' }}>{{ category.getTitle }}</option>
                            {% endfor %}
                        </select>
                    </div>
                    <div class="col-lg-2 form-group">
                        <label>&nbsp;</label>
                        <div class="btn-group" style="display: block">
                            <button type="submit" class="btn btn-info"><i class="fa fa-filter"></i> Xem</button>
                            <a href="{{ MODULE_URL }}view/{{ accounting.getId }}" class="btn btn-default"><i class="fa fa-refresh"></i> Bỏ lọc</a>
                        </div>
                    </div>
                </div>
                </form>
                <table class="table dataTable table-responsive table-hover table-striped">
                    <thead>
                        <tr>
                            <th style="width: 80px">{% lang accounting_transaction_header_date = 'Ngày' %}</th>
                            <th style="width: 100px">{% lang accounting_transaction_header_number = 'Số giao dịch' %}</th>
                            <th>{% lang accounting_transaction_header_category = 'Hạng mục' %}</th>
                            <th>{% lang accounting_transaction_header_description = 'Diễn giải' %}</th>
                            <th style="width: 100px">{% lang accounting_transaction_header_deposit = 'Thu' %}</th>
                            <th style="width: 100px">{% lang accounting_transaction_header_withdraw = 'Chi' %}</th>
                            <th style="width: 100px">{% lang accounting_transaction_header_balance = 'Số dư' %}</th>
                            <th style="width: 50px">{% lang global_header_edit = 'Sửa' %}</th>
                            <th style="width: 50px">{% lang global_header_delete = 'Xoá' %}</th>
                        </tr>
                    </thead>
                    <tbody>
                    {% for key, row in transactions %}
                        <tr>
                            <td>{{ row.getDate|date('d/m/Y') }}</td>
                            <td align="right">{{ row.getNumber }}</td>
                            <td>{% if row.category.getTitle is not empty %}
                                    {% if row.getDeposit is not empty %}<small class='label bg-green'>
                                    {% else %}<small class='label bg-blue'>
                                    {% endif %}{{ row.category.getTitle }}</small>
                                {% endif %}
                            </td>
                            <td>{{ row.getDescription }}</td>
                            <td align="right">{{ accounting.currency.getSymbol }} {{ row.getDeposit|number_format(2) }}</td>
                            <td align="right">{{ accounting.currency.getSymbol }} {{ row.getWithdraw|number_format(2) }}</td>
                            <td align="right">{{ accounting.currency.getSymbol }} {{ row.getBalance|number_format(2) }}</td>
                            <td><a href="{{ MODULE_URL }}edit/{{ row.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                            <td><a data-objact="delete" data-objname="{{ row.getFirstName }}" data-objid="{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#">
                                    <i class="text-red fa fa-2x fa-close">&nbsp;</i>
                                </a>
                            </td>
                        </tr>
                    {% endfor %}
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan=4>&nbsp;</td>
                            <td align="right">{{ accounting.currency.getSymbol }} {{ accounting.totalDeposit|number_format(2) }}</td>
                            <td align="right">{{ accounting.currency.getSymbol }} {{ accounting.totalWithdraw|number_format(2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div><!-- .box-body -->
    </div><!-- .box -->
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
{% include 'Accounting/view.js.tpl' %}
{% endblock custom_js %}
