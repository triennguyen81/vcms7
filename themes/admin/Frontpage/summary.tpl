<div class="col-md-3 col-sm-6 col-xs-12">
        <div class="info-box">
            <span class="info-box-icon bg-aqua"><i class="fa fa-cogs" aria-hidden="true"></i></span>

            <div class="info-box-content">
                <span class="info-box-text">CPU Traffic</span>
                <span class="info-box-number">{{ cpuload }}<small>%</small></span>
            </div>
            <!-- /.info-box-content -->
        </div>
        <!-- /.info-box -->
    </div>
   <div class="clearfix visible-sm-block"></div>
{% if totalArticles is not empty %}
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="info-box">
            <span class="info-box-icon bg-red"><i class="fa fa-bookmark-o" aria-hidden="true"></i></span>

            <div class="info-box-content">
                <span class="info-box-text">{% lang dashboard_total_article = 'Tổng số bài viết' %}</span>
                <span class="info-box-number">{{ totalArticles|number_format }}</span>
            </div>
            <!-- /.info-box-content -->
        </div>
        <!-- /.info-box -->
    </div>
{% endif %}
    <!-- fix for small devices only -->
    <div class="clearfix visible-sm-block"></div>
{% if totalContactNew is not empty %}
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="info-box">
            <span class="info-box-icon bg-yellow"><i class="fa fa-compress" aria-hidden="true"></i></span>

            <div class="info-box-content">
                <span class="info-box-text">{% lang dashboard_new_contact = 'Liên hệ mới' %}</span>
                <span class="info-box-number"><a href="{{ BASE_URL }}contact">{{ totalNewContact['contact'] }}</a></span>
            </div>
            <!-- /.info-box-content -->
        </div>
        <!-- /.info-box -->
    </div>
{% endif %}
    <div class="clearfix visible-sm-block"></div>
{% if totalOrder is not empty %}
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="info-box">
            <span class="info-box-icon bg-green"><i class="fa fa-cart-plus" aria-hidden="true"></i></span>

            <div class="info-box-content">
                <span class="info-box-text">{% lang dashboard_total_order = 'Đơn hàng' %}</span>
                <span class="info-box-number"><a href="vsadmin.php?vs=order">{{ totalOrder|number_format }}</a></span>
            </div>
            <!-- /.info-box-content -->
        </div>
        <!-- /.info-box -->
    </div>
    {% endif %}
    <!-- /.col -->
