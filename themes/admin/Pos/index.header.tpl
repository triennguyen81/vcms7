<div class="col-md-3 col-sm-6 col-xs-12">
    <div class="info-box">
        <span class="info-box-icon bg-aqua"><i class="fa fa-usd"></i></span>
        <div class="info-box-content">
            <span class="info-box-text">{% lang pos_sale = 'Doanh số' %}</span>
            <span class="info-box-number">
                {% set saleTotal = saleStatistic.sales.total %}
                {% set saleTarget = saleStatistic.totalSaleTargetByDateRange(dateRange) %}
                <small>$</small> {{ saleTotal|number_format(2) }}
                <small style="color: #b5bbc8">(<span class="text-{% if saleTotal < saleTarget %}red{% elseif saleTotal > saleTarget %}green{% else %}yellow{% endif %}">{{ (saleTotal/(saleTarget==0?1:saleTarget)*100)|number_format(2) }}%</span>)</small>
            </span>
            <span class="help-block">{% lang pos_target = 'Chỉ tiêu' %}: <small>$</small> {{ saleTarget|number_format(2) }}</span>
        </div>
    <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
</div>
<div class="col-md-3 col-sm-6 col-xs-12">
    <div class="info-box">
        <span class="info-box-icon bg-yellow"><i class="fa fa-usd"></i></span>
        <div class="info-box-content">
            <span class="info-box-text">{% lang pos_sale_cost = 'Chi phí' %}</span>
            <span class="info-box-number">
                <small>$</small> {{ posStatistic.totalCost|number_format(2) }}
                <small style="color: #b5bbc8">(<span class="text-blue">{{ (posStatistic.totalCost/(saleTotal==0?1:saleTotal)*100)|number_format(2) }}%</span> {% lang pos_of_sale = 'doanh số' %})</small>
            </span>
        </div>
    <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
</div>
<div class="col-md-3 col-sm-6 col-xs-12">
    <div class="info-box">
        <span class="info-box-icon bg-red"><i class="fa fa-usd"></i></span>
        <div class="info-box-content">
            <span class="info-box-text">{% lang pos_sale_profit = 'Lợi nhuận' %}</span>
            <span class="info-box-number">
                {% set saleProfit = saleStatistic.sales.total-posStatistic.totalCost %}
                <small>$</small> {{ saleProfit|number_format(2) }}
                <small style="color: #b5bbc8">(<span class="text-blue">{{ (saleProfit/(saleTotal==0?1:saleTotal)*100)|number_format(2) }}%</span> {% lang pos_of_sale = 'doanh số' %})</small>
            </span>
        </div>
    <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
</div>
<div class="col-md-3 col-sm-6 col-xs-12">
    <div class="info-box">
        <span class="info-box-icon bg-green"><i class="fa fa-usd"></i></span>
        <div class="info-box-content">
            <span class="info-box-text">{% lang pos_sale_balance = 'Kết tiền' %}</span>
            <span class="info-box-number"><small>$</small> {{ posStatistic.balance|number_format(2) }}</span>
        </div>
    <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
</div>
