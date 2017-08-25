<div class="col-md-3 col-sm-6 col-xs-12">
    <div class="info-box">
        <span class="info-box-icon bg-aqua"><i class="fa fa-usd"></i></span>
        <div class="info-box-content">
            <span class="info-box-text">{% lang pos_sale = 'Doanh số' %}</span>
            <span class="info-box-number"><small>$</small> {{ saleStatistic.sales.total|number_format(2) }}</span>
        </div>
    <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
</div>
<div class="col-md-3 col-sm-6 col-xs-12">
    <div class="info-box">
        <span class="info-box-icon bg-yellow"><i class="fa fa-usd"></i></span>
        <div class="info-box-content">
            <span class="info-box-text">Chi phí</span>
            <span class="info-box-number"><small>$</small> {{ posStatistic.totalCost|number_format(2) }}</span>
        </div>
    <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
</div>
<div class="col-md-3 col-sm-6 col-xs-12">
    <div class="info-box">
        <span class="info-box-icon bg-red"><i class="fa fa-usd"></i></span>
        <div class="info-box-content">
            <span class="info-box-text">Lợi nhuận</span>
            <span class="info-box-number"><small>$</small> {{ (saleStatistic.sales.total-posStatistic.totalCost)|number_format(2) }}</span>
        </div>
    <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
</div>
<div class="col-md-3 col-sm-6 col-xs-12">
    <div class="info-box">
        <span class="info-box-icon bg-green"><i class="fa fa-usd"></i></span>
        <div class="info-box-content">
            <span class="info-box-text">Kết tiền</span>
            <span class="info-box-number"><small>$</small> {{ posStatistic.balance|number_format(2) }}</span>
        </div>
    <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
</div>
