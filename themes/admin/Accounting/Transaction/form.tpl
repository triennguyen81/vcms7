{% extends 'layout.tpl' %}
{% block header %}{% lang accounting_form_header = 'Ghi nhận giao dịch' %}{% endblock %}
{% block body %}
<form id="frm-accounting-transaction" action="{{ MODULE_URL }}transaction/save/{{ transaction.getId }}" method="post">
<input type="hidden" name="accounting_id" value="{{ accounting.getId }}" />
<div class="col-lg-12">
    <div class="box box-info">
        <div class="box-header">
            <div class="pull-right btn-group">
                <a href="{{ MODULE_URL }}{{ transaction.getId?'transaction/view/'~accounting.getId }}" class="btn btn-default"><i class="fa fa-reply"></i> {% lang global_back = "Quay lại" %}</a>
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>
            </div>
            <i class="fa fa-sign-in text-light-blue"></i>
            <h3 class="box-title">{% lang accounting_name = 'Tài khoản' %}: <b>{{ accounting.getTitle }}</b></h3>
            <p class="help-block inline">- {% lang accounting_current_balance = 'Số dư hiện tại' %}: <b>{{ accounting.currency.getSymbol }} {{ accounting.getBalance|number_format(2) }}</b></p>
            <p class="help-block">{{ accounting.getDescription }}</p>
        </div>
        <!-- /.box-header -->
        <div class="box-body no-padding">
            <div id="transaction-error" class="alert alert-danger alert-dismissible" style="display: none;">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h4><i class="icon fa fa-ban"></i> {% lang global_error_header = 'Có lỗi xảy ra!' %}</h4>
                <div id="transaction-error-message"></div>
            </div>
            <div class="col-lg-7 col-md-12">
                <div class="row">
                    <div class="col-lg-4 col-sm-6 col-xs-12 form-group">
                        <label>{% lang accounting_transaction_date = 'Ngày ghi nhận' %}</label>
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-calendar"></i>
                            </div>
                           <input value="{{ transaction.date.displayDate }}" type="text" placeholder="{% lang noedit accounting_transaction_date_today = "Hôm nay" %}" class="datepicker form-control" name="date" />
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 col-xs-12 form-group">
                        <label>{% lang accounting_transaction_type = "Loại giao dịch" %}</label>
                        <select id="transaction-type" name="type" class="vs-select form-control">
                            {% for key, text in constant('VSAccountingTransactionType::TYPE') %}
                            <option value="{{ key }}"{{ key == transaction.getType?' selected' }}>{{ LANG.t('accounting_transaction_type_'~key, text) }}</option>
                            {% endfor %}
                        </select>
                    </div>
                    <div class="col-lg-4 col-sm-12 col-xs-12 form-group">
                        <label>{% lang accounting_transaction_amount = 'Số tiền' %}  <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                        <div class="input-group">
                            <input value="{{ transaction.amount|number_format(2) }}" type="text" class="vs-number form-control" name="amount" style="text-align: right" />
                            <div class="input-group-addon">{{ accounting.currency.getSymbol }}</div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12 form-group">
                        <label>{% lang accounting_transaction_category = 'Hạng mục' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                        <select data-placeholder="{% lang accounting_transaction_category_input = 'Nhập chi tiết' %}" name="category" class="accounting-transaction-category form-control">
                            {% if transaction.getId %}<option value="{{ transaction.category.getId }}">{{ transaction.category.getTitle }}</option>
                            {% else %}<option></option>{% endif %}
                        </select>
                        <p class="help-block">{% lang accounting_transaction_category_help = 'Điền các hạng mục lớn để phân loại các khoản thu hoặc chi phí. Ví dụ: Chi phí điện, chi phí lương... Lưu ý: cần quy định các hạng mục thống nhất để thống kê trong báo cáo chính xác.' %}</p>
                    </div>
                    <div class="col-lg-12 form-group">
                        <label>{% lang accounting_transaction_description = 'Nội dung giao dịch' %}  <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                        <textarea rows=4 name="description" class="form-control">{{ transaction.getDescription }}</textarea>
                        <p class="help-block">{% lang accounting_transaction_description_help = 'Điền các nội dung diễn giải chi tiết cho giao dịch.' %}</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 col-md-12">
                <div class="form-group">
                    <label>{% lang accounting_transaction_person = 'Đối tác giao dịch' %}</label>
                    <div class="input-group">
                        <select data-placeholder="{% lang accounting_transaction_person_placeholder = 'Nhập tên đối tác giao dịch' %}" name="person_id" style="width: 200px;" class="accounting-person">
                            {% if transaction.getId %}<option value="{{ transaction.person.getId }}" selected>{{ transaction.person.getFirstName }} {{ transaction.person.getLastName }}</option>
                            {% else %}<option></option>{% endif %}
                        </select>
                        <span class="input-group-btn inline">
                            <button data-toggle="modal" data-target="#modal-profile" data-callback="accountingCreateProfile"  type="button" class="btn btn-info">{% lang accounting_person_btn_quick_create = 'Thêm thông tin đối tác' %}</button>
                        </span>
                    </div>
                    <p class="help-block">{% lang accounting_person_btn_quick_create_help = 'Bấm thêm thông tin đối tác nếu không tìm thấy trong danh sách.' %}</p>
                </div>
                <div class="form-group">
                    <label>{% lang accounting_receipt_code = 'Mã chứng từ' %}</label>
                    <input name="receipt[id]" type="hidden" value="{{ transaction.receipt.getId }}" />
                    <input value="{{ transaction.receipt.getCode }}" type="text" class="form-control" name="receipt[code]" />
                    <p class="help-block">{% lang accounting_receipt_code_help = 'Nhập số hoá đơn (nếu có) để tiện cho việc tra cứu chứng từ sau này' %}</p>
                </div>
            </div>
        </div><!-- .box-body -->
        <div class="box-footer">
            <div class="pull-right btn-group">
                <a href="{{ MODULE_URL }}" class="btn btn-default"><i class="fa fa-reply"></i> {% lang global_back = "Quay lại" %}</a>
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>
            </div>
        </div>
    </div><!-- .box -->
</div>
</form>
{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
{% include 'Accounting/Transaction/form.js.tpl' %}
{% endblock custom_js %}
