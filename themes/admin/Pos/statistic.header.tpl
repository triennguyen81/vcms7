<div class="col-md-3 col-sm-6 col-xs-12">
    <div class="info-box">
        <span class="info-box-icon bg-aqua">
            {% if pos.getId %}<a title='{% lang pos_view_sale_activity = 'Xem hoạt động bán hàng của cửa hàng' %}: {{ pos.getTitle }}' class="text-white" href="{{ MODULE_URL }}sale/view/{{ pos.getId }}"><i class="fa fa-usd"></i></a>
            {% else %}<i class="fa fa-usd"></i></a>{% endif %}
        </span>
        <div class="info-box-content">
            <span class="info-box-text">
                {% if pos.getId %}<a title='{% lang pos_view_sale_activity = 'Xem hoạt động bán hàng của cửa hàng' %}: {{ pos.getTitle }}' href="{{ MODULE_URL }}sale/view/{{ pos.getId }}">{% lang pos_sale = 'Doanh số' %}</a>
                {% else %}{% lang pos_sale = 'Doanh số' %}</span>{% endif %}
            </span>
            <span class="info-box-number">
                {% set saleTotal = saleStatistic.sales.total %}
                {% set saleTarget = saleStatistic.totalSaleTargetByDateRange(dateRange) %}
                {% if pos.getId %}<a title='{% lang pos_view_sale_activity = 'Xem hoạt động bán hàng của cửa hàng' %}: {{ pos.getTitle }}' href="{{ MODULE_URL }}sale/view/{{ pos.getId }}"><small>$</small> {{ saleTotal|number_format(2) }}</a>
                {% else %}<small>$</small> {{ saleTotal|number_format(2) }}{% endif %}
                <small style="color: #b5bbc8">(<span class="text-{% if saleTotal < saleTarget %}red{% elseif saleTotal > saleTarget %}green{% else %}yellow{% endif %}">{{ (saleTotal/(saleTarget==0?1:saleTarget)*100)|number_format(2) }}%</span>)</small>
            </span>
            <span class="help-block">
                {% if pos.getId %}<a title='{% lang pos_view_target = 'Xem chi tiết chỉ tiêu thiết lập của cửa hàng' %}: {{ pos.getTitle }}' href="{{ MODULE_URL }}target/{{ pos.getId }}">{% lang pos_target = 'Chỉ tiêu' %}: <small>$</small> {{ saleTarget|number_format(2) }}</span></a>
                {% else %}{% lang pos_target = 'Chỉ tiêu' %}: <small>$</small> {{ saleTarget|number_format(2) }}</span>{% endif %}
        </div>
    <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
</div>
<div class="col-md-3 col-sm-6 col-xs-12">
    <div class="info-box">
        <span class="info-box-icon bg-yellow">
        {% if pos.getId %}<a href="{{ BASE_URL }}accounting/transaction/view/{{ pos.accounting.getId }}&transaction_type={{ constant('VSAccountingTransactionType::WITHDRAW') }}" title="{% lang pos_accounting_view_transaction = 'Xem các giao dịch của cửa hàng này' %}"><i class="fa fa-play"></i></a>
        {% else %}<i class="fa fa-play"></i>{% endif %}
        </span>
        <div class="info-box-content">
            <span class="info-box-text">
            {% if pos.getId %}<a href="{{ BASE_URL }}accounting/transaction/view/{{ pos.accounting.getId }}&transaction_type={{ constant('VSAccountingTransactionType::WITHDRAW') }}" title="{% lang pos_accounting_view_transaction = 'Xem các giao dịch của cửa hàng này' %}">{% lang pos_sale_cost = 'Chi phí' %}</a>
            {% else %}{% lang pos_sale_cost = 'Chi phí' %}{% endif %}
            </span>
            <span class="info-box-number">
                {% if pos.getId %}<a href="{{ BASE_URL }}accounting/transaction/view/{{ pos.accounting.getId }}&transaction_type={{ constant('VSAccountingTransactionType::WITHDRAW') }}" title="{% lang pos_accounting_view_transaction = 'Xem các giao dịch của cửa hàng này' %}"><small>$</small> {{ posStatistic.totalCost|number_format(2) }}</a>
                {% else %}<small>$</small> {{ posStatistic.totalCost|number_format(2) }}{% endif %}
                <small style="color: #b5bbc8">(<span class="text-blue">{{ (posStatistic.totalCost/(saleTotal==0?1:saleTotal)*100)|number_format(2) }}%</span> {% lang pos_of_sale = 'doanh số' %})</small>
            </span>
        </div>
    <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
</div>
<div class="col-md-3 col-sm-6 col-xs-12">
    <div class="info-box">
        <span class="info-box-icon bg-red">
        {% if pos.getId %}<a href="{{ BASE_URL }}accounting/transaction/view/{{ pos.accounting.getId }}" title="{% lang pos_accounting_view_transaction = 'Xem các giao dịch của cửa hàng này' %}"><i class="fa fa-tachometer"></i></a>
        {% else %}<i class="fa fa-tachometer"></i>{% endif %}
        </span>
        <div class="info-box-content">
            <span class="info-box-text">
            {% if pos.getId %}<a href="{{ BASE_URL }}accounting/transaction/view/{{ pos.accounting.getId }}" title="{% lang pos_accounting_view_transaction = 'Xem các giao dịch của cửa hàng này' %}">{% lang pos_sale_profit = 'Lợi nhuận' %}</a>
            {% else %}{% lang pos_sale_profit = 'Lợi nhuận' %}{% endif %}
            </span>
            <span class="info-box-number">
                {% set saleProfit = saleStatistic.sales.total-posStatistic.totalCost %}
                {% if pos.getId %}<a href="{{ BASE_URL }}accounting/transaction/view/{{ pos.accounting.getId }}" title="{% lang pos_accounting_view_transaction = 'Xem các giao dịch của cửa hàng này' %}"><small>$</small> {{ saleProfit|number_format(2) }}</a>
                {% else %}<small>$</small> {{ saleProfit|number_format(2) }}{% endif %}
                <small style="color: #b5bbc8">(<span class="text-blue">{{ (saleProfit/(saleTotal==0?1:saleTotal)*100)|number_format(2) }}%</span> {% lang pos_of_sale = 'doanh số' %})</small>
            </span>
        </div>
    <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
</div>
<div class="col-md-3 col-sm-6 col-xs-12">
    <div class="info-box">
        <span class="info-box-icon bg-green">
        {% if pos.getId %}<a href="{{ BASE_URL }}accounting/transaction/view/{{ pos.accounting.getId }}" title="{% lang pos_accounting_view_transaction = 'Xem các giao dịch của cửa hàng này' %}"><i class="fa fa-retweet"></i></a>
        {% else %}<i class="fa fa-retweet"></i>{% endif %}
        </span>
        <div class="info-box-content">
            <span class="info-box-text">
            {% if pos.getId %}<a href="{{ BASE_URL }}accounting/transaction/view/{{ pos.accounting.getId }}" title="{% lang pos_accounting_view_transaction = 'Xem các giao dịch của cửa hàng này' %}">{% lang pos_sale_balance = 'Kết tiền' %}</a>
            {% else %}{% lang pos_sale_balance = 'Kết tiền' %}{% endif %}
            </span>
            <span class="info-box-number">
            {% if pos.getId %}<a href="{{ BASE_URL }}accounting/transaction/view/{{ pos.accounting.getId }}" title="{% lang pos_accounting_view_transaction = 'Xem các giao dịch của cửa hàng này' %}"><small>$</small> {{ posStatistic.balance|number_format(2) }}</a>
            {% else %}<small>$</small> {{ posStatistic.balance|number_format(2) }}{% endif %}
            </span>
        </div>
    <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
</div>
