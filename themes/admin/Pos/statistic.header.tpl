<div class="col-lg-3 col-md-6 col-sm-12 col-xs-6">
    <a title="{% lang pos_view_sale_activity = 'Xem hoạt động bán hàng của cửa hàng' %}{{ pos.getId?': '~pos.getTitle }}" href="{{ BASE_URL }}pos/sale/view/{{ pos.getId }}">
        <div class="info-box">
            <span class="info-box-icon bg-aqua">
                <i class="fa fa-usd"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">{% lang pos_sale = 'Doanh số' %}</span>
                <span class="info-box-number">
                    {% set saleTotal = saleStatistic.sales.total %}
                    {% set saleTarget = saleStatistic.totalSaleTargetByDateRange(dateRange) %}
                    {% hasperm 'pos/owner' %}
                    <small>$</small> {{ saleTotal|number_format(2) }}
                    <small style="color: #b5bbc8">(<span class="text-{% if saleTotal < saleTarget %}red{% elseif saleTotal > saleTarget %}green{% else %}yellow{% endif %}">{{ (saleTotal/(saleTarget==0?1:saleTarget)*100)|number_format(2) }}%</span>)</small>
                    {% noperm %}
                    <small style="color: #b5bbc8"><span class="text-{% if saleTotal < saleTarget %}red{% elseif saleTotal > saleTarget %}green{% else %}yellow{% endif %}">{{ (saleTotal/(saleTarget==0?1:saleTarget)*100)|number_format(2) }}%</span></small>
                    {% endperm %}
                </span>
                {% hasperm 'pos/owner' %}<span class="help-block">{% lang pos_target = 'Chỉ tiêu' %}: <small>$</small> {{ saleTarget|number_format(2) }}</span>{% endperm %}
            </div>
        <!-- /.info-box-content -->
        </div>
    </a>
    <!-- /.info-box -->
</div>
{% hasperm 'pos/owner' %}
<div class="col-lg-3 col-md-6 col-sm-12 col-xs-6">
    <a href="{{ BASE_URL }}accounting/transaction/view/{{ pos.accounting.getId }}&transaction_type={{ constant('VSAccountingTransactionType::WITHDRAW') }}" title="{% lang pos_accounting_view_transaction = 'Xem các giao dịch của cửa hàng này' %}">
        <div class="info-box">
            <span class="info-box-icon bg-yellow"><i class="fa fa-play"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">{% lang pos_sale_cost = 'Chi phí' %}</span>
                <span class="info-box-number">
                    <small>$</small> {{ posStatistic.totalCost|number_format(2) }}
                </span>
                <span class="help-block"><small style="color: #b5bbc8">(<span class="text-blue">{{ (posStatistic.totalCost/(saleTotal==0?1:saleTotal)*100)|number_format(2) }}%</span> {% lang pos_of_sale = 'doanh số' %})</small></span>
            </div>
        <!-- /.info-box-content -->
        </div>
    </a>
    <!-- /.info-box -->
</div>
<div class="col-lg-3 col-md-6 col-sm-12 col-xs-6">
    <a href="{{ BASE_URL }}accounting/transaction/view/{{ pos.accounting.getId }}" title="{% lang pos_accounting_view_transaction = 'Xem các giao dịch của cửa hàng này' %}">
        <div class="info-box">
            <span class="info-box-icon bg-red"><i class="fa fa-tachometer"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">{% lang pos_sale_profit = 'Lợi nhuận' %}</span>
                <span class="info-box-number">
                    {% set saleProfit = saleStatistic.sales.total-posStatistic.totalCost %}
                    <small>$</small> {{ saleProfit|number_format(2) }}
                </span>
                <span class="help-block"><small style="color: #b5bbc8">(<span class="text-blue">{{ (saleProfit/(saleTotal==0?1:saleTotal)*100)|number_format(2) }}%</span> {% lang pos_of_sale = 'doanh số' %})</small></span>
            </div>
        <!-- /.info-box-content -->
        </div>
    </a>
    <!-- /.info-box -->
</div>
<div class="col-lg-3 col-md-6 col-sm-12 col-xs-6">
    <a href="{{ BASE_URL }}accounting/transaction/view/{{ pos.accounting.getId }}" title="{% lang pos_accounting_view_transaction = 'Xem các giao dịch của cửa hàng này' %}">
        <div class="info-box">
            <span class="info-box-icon bg-green"><i class="fa fa-retweet"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">{% lang pos_sale_balance = 'Sổ quỹ' %}</span>
                <span class="info-box-number"><small>$</small> {{ posStatistic.balance|number_format(2) }}</span>
            </div>
        <!-- /.info-box-content -->
        </div>
        <!-- /.info-box -->
    </a>
</div>
{% endperm %}
