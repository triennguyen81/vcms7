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
