{% extends 'layout.tpl' %}
{% block header %}{% lang accounting_form_header = 'Ghi nhận giao dịch' %}{% endblock %}
{% block body %}
<form id="frm-warehouse-deposit" action="{{ MODULE_URL }}transaction" method="post">
<input type="hidden" name="accounting_id" value="{{ accounting.getId }}" />
<div class="col-lg-12">
    <div class="box box-info">
        <div class="box-header">
            <div class="pull-right btn-group">
                <a href="{{ MODULE_URL }}" class="btn btn-default"><i class="fa fa-reply"></i> {% lang global_back = "Quay lại" %}</a>
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_update = "Cập nhật" %}</button>
            </div>
            <i class="fa fa-sign-in text-light-blue"></i>
            <h3 class="box-title">{% lang accounting_name = 'Tài khoản' %}: <b>{{ accounting.getTitle }}</b></h3>
            <p class="help-block inline">- Số dư hiện tại: <b>{{ accounting.currency.getSymbol }} {{ accounting.getBalance|number_format(2) }}</b></p>
            <p class="help-block">{{ accounting.getDescription }}</p>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <div class="col-lg-12">
                <div class="row">
                    <div class="col-lg-2 form-group">
                        <label>Ngày ghi nhận</label>
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-calendar"></i>
                            </div>
                           <input type="text" placeholder="{% lang noedit warehouse_date_today = "Hôm nay" %}" class="datepicker form-control" name="date" />
                        </div>
                    </div>
                    <div class="col-lg-2 form-group">
                        <label>{% lang accounting_transaction_type = "Loại giao dịch" %}</label>
                        <select name="transaction_type" class="vs-select form-control">
                            {% for key, text in constant('VSAccountingTransactionType::TYPE') %}
                            <option value="{{ key }}">{{ LANG.t('accounting_transaction_type_'~key, text) }}</option>
                            {% endfor %}
                        </select>
                    </div>
                    <div class="col-lg-3 form-group">
                        <label>Chi tiết</label>
                        <select class="vs-select form-control">
                            <option value="1">CCC</option>
                            <option value="2">CDM</option>
                        </select>
                    </div>
                    <div class="col-lg-5 form-group">
                        <label>Đối tác giao dịch</label>
                        <div class="input-group">
                            <select name="person_id" style="width: 200px;" class="accounting-person">
                            </select>
                            <span class="input-group-btn inline">
                                <button data-toggle="modal" data-target="#modal-profile" data-callback="warehouseCreateProfile"  type="button" class="btn btn-info">{% lang profile_btn_quick_create = 'Thêm người giao hàng' %}</button>
                            </span>
                        </div>
                        <p class="help-block">{% lang profile_btn_quick_create_help = 'Bấm thêm người giao hàng nếu không tìm thấy trong danh sách.' %}</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 form-group">
                <label>Số tiền</label>
                <input type="text" class="form-control" name="receipt[code]" />
            </div>
            <div class="col-lg-3 form-group">
                <label>Số chứng từ</label>
                <input type="text" class="form-control" name="receipt[code]" />
                <p class="help-block">Không bắt buộc</p>
            </div>
            <div class="col-lg-6 form-group">
                <label>Ghi chú</label>
                <textarea class="form-control"></textarea>
            </div>
        </div><!-- .box-body -->
        <div class="box-footer">
            <div class="pull-right btn-group">
                <a href="{{ MODULE_URL }}" class="btn btn-default"><i class="fa fa-reply"></i> {% lang global_back = "Quay lại" %}</a>
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_update = "Cập nhật" %}</button>
            </div>
        </div>
    </div><!-- .box -->
</div>
</form>
{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
{% include 'Accounting/transaction.form.js.tpl' %}
{% endblock custom_js %}
