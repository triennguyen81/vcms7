<form action="{{ MODULE_URL }}transaction/view/{{ accounting.getId }}" method="post">
<div class="row form-group">
    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-6 form-group">
        <label>{% lang accounting_account = 'Tài khoản' %}</label>
        <select data-placeholder="{% lang accounting_view_all = 'Tất cả' %}" id="accounting-account" class="vs-select form-control">
            <option></option>
            {% for account in accountings %}
            <option value="{{ account.getId }}" {{ account.getId==accounting.getId?' selected':'' }}>{{ account.getTitle }}</option>
            {% endfor %}
        </select>
    </div>
    <div id="accounting-date-range">
        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-6 form-group">
            <label>{% lang accounting_date_range = 'Thời gian giao dịch' %}</label>
            <div class="input-group">
                <div class="input-group-addon">
                     <i class="fa fa-calendar"></i>
                </div>
               <input id="accounting-view-date" class="form-control" type="text" placeholder="{% lang noedit accounting_transaction_date_today = 'Hôm nay' %}" />
            </div>
        </div>
    </div>
    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-6  form-group">
        <label>{% lang accounting_transaction_type = 'Loại giao dịch' %}</label>
        <select id="transaction-type" name="transaction_type" class="vs-select form-control">
            <option value="">{% lang global_all = 'Tất cả' %}</option>
            {% for key, text in constant('VSAccountingTransactionType::TYPE') %}
            <option value="{{ key }}"{{ key==REQUEST.get('transaction_type')?' selected':'' }}>{{ LANG.t('accounting_transaction_type_'~key, text) }}</option>
            {% endfor %}
        </select>
    </div>
    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-6  form-group">
        <label>{% lang accounting_transaction_category = 'Hạng mục' %}</label>
        <select id="transaction-category" name="category_id" class="vs-select form-control">
            <option value="">{% lang global_all = 'Tất cả' %}</option>
            {% for categoryId, category in categories %}
            <option value="{{ categoryId }}"{{ categoryId==REQUEST.get('category_id')?' selected':'' }}>{{ category.getTitle }}</option>
            {% endfor %}
        </select>
    </div>
    <div class="col-lg-2 form-group">
        <label class="hidden-xs">&nbsp;</label>
        <div class="btn-group" style="display: block">
            <button type="submit" class="btn btn-info"><i class="fa fa-filter"></i> Xem</button>
            <a href="{{ MODULE_URL }}transaction/view/{{ accounting.getId }}" class="btn btn-default"><i class="fa fa-refresh"></i> Bỏ lọc</a>
        </div>
    </div>
</div>
</form>
