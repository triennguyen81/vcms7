{% extends 'layout.tpl' %}
{% block custom_css %}
<style type="text/css">
.promotion-info h5 { padding: 5px; }
.user-info dt, .user-info dd {
    float: left;
}
.user-info dt {
    width: 75px;
    font-weight: normal;
    font-style:italic;
    clear: both;
}
</style>
{% endblock %}
{% block header %}{{ LANG.t('promotion_index_header',"Quản Lý Sự Kiện") }} {% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-newspaper-o text-light-blue"></i>
            <h3 class="box-title">{{ promotion.getTitle }}</h3>
            <div class="pull-right">
                <a href="{{ MODULE_URL }}" class="btn btn-default"><i class="fa fa-reply"></i> {% lang global_back = "Quay lại" %}</a>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <div class="col-md-12">
                <div class="row">
                    <div class="promotion-info col-md-5">
                        <h5 class="bg-aqua-active">{% lang promotion_info = "Thông tin chương trình" %}</h5>
                        <dl class="dl-horizontal">
                            <dt>{% lang promotion_type = "Loại chương trình" %}:</dt><dd>{{ LANG.t('promotion_type_'~promotion.getType) }}
                                {% if promotion.getType == constant("VSPromotionType::COUPON_CODE") %}
                                    (<i>{{ LANG.t('promotion_coupon_code_type_'~promotion.typeEntity.getType) }}</i><b>{{ promotion.typeEntity.getType != constant('VSPromotionCouponCodeType::MULTI_CODE') ? ':' ~ promotion.typeEntity.getCode }}</b>)
                                {% endif %}
                            </dd>
                            <dt>{% lang promotion_start_day = "Thời gian bắt đầu" %}:</dt><dd>{{ promotion.start.format('d/m/Y H:i') }}</dd>
                            <dt>{% lang promotion_end_day = "Thời gian bắt đầu" %}:</dt><dd>{{ promotion.end.format('d/m/Y H:i') }}</dd>
            				<dt>{% lang promotion_min_value = "Giá trị thấp nhất" %}:</dt><dd>{{ promotion.getMinValue|number_format }} {% lang global_currency = "đ" %}</dd>
            				<dt>{% lang promotion_value = "Giá trị khuyến mãi" %}:</dt><dd><b>{{ promotion.getValue|number_format }}</b>
                                {% if promotion.getValueType == constant("VSPromotionValueType::FIXED") %} {% lang global_currencty = "đ" %}
                                {% else %}%{% endif %}
                            </dd>
            			</dl>
                    </div>
                    <div class="promotion-info col-md-5">
                        <h5 class="bg-aqua-active">{% lang promotion_order_detail = "Thống kê đơn hàng" %}</h5>
                        <dl class="dl-horizontal">
                            <dt>{% lang promotion_total_order = "Tổng đơn hàng" %}:</dt><dd>{{ statistic.totalOrder|number_format }}</dd>
                            <dt>{% lang promotion_order_in_progress = "Đang xử lý" %}:</dt><dd>{{ statistic.totalInProgressOrder|number_format }}</dd>
                            <dt>{% lang promotion_order_finished = "Hoàn tất giao dịch" %}:</dt><dd>{{ statistic.finishedOrder|number_format }}</dd>
            				<dt>{% lang promotion_order_total = "Tổng giá trị đơn hàng" %}:</dt><dd>{{ statistic.orderTotal|number_format }} {% lang global_currency = "đ" %}</dd>
                            {% if promotion.getType == constant('VSPromotionType::COUPON_CODE') %}
                            <dt>{% lang promotion_total_coupon_code = "Tổng số lượng mã" %}:</dt><dd>{{ statistic.promotion.typeEntity.getLimit|number_format }}</dd>
                            {% endif %}
            			</dl>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3 col-md-offset-3">
                        <select id="filter-collaborator" class="form-control vsselect">
                            <option value="">{% lang promotion_collaborator_filter = '-- Lọc theo Cộng Tác Viên' %}</option>
                        {% for co in collaborators %}
                            <option value="{{ co.getId }}">
                                {{ co.getName }}
                            </option>
                        {% endfor %}
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select id="filter-order-status" class="form-control">
                            <option value="-1">{% lang promotion_order_filter = '-- Lọc theo trạng thái đơn hàng --' %}</option>
                            <option value="2">{% lang promotion_order_filter_finished = 'Đã thanh toán' %}</option>
                            <option value="3">{% lang promotion_order_filter_finish_yet = 'Chưa thanh toán' %}</option>
                        </select>
                    </div>
                    <table id="orders-list" class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>{% lang order_code = "Mã đơn hàng" %}</th>
                                {% if orderCouponCodes is not empty %}
                                    <th>{% lang order_coupon_code = 'Mã khuyến mãi' %}</th>
                                    {#<th>{% lang order_coupon_code_remain = 'Số lần sử dụng còn lại' %}</th>#}
                                    <th>{% lang order_collaborator = 'Cộng Tác Viên' %}</th>
                                {% endif %}
                                <th style="width: 250px;">{% lang order_user = "Người đặt" %}</th>
                                <th>{% lang order_address = "Địa chỉ" %}</th>
                                <th style="width: 100px;">{% lang order_total = "Tổng cộng" %}</th>
                                <th>{% lang order_date = "Ngày đặt hàng" %}</th>
                                <th style="width: 150px;">{% lang global_status = "Trạng thái" %}</th>
                                <th style="width: 100px;">{% lang order_action = "Tác vụ" %}</th>
                            </tr>
                        </thead>
                        <tbody id="order-data">
                            {% set orders = statistic.orders %}
                            {% include 'Order/list.tpl' %}
                        </tbody>
                    </table>
                </div>
            </div>
        </div><!-- .box-body -->
        <div class="box-footer">
            {# include 'partials/paging.tpl' #}
        </div>
    </div><!-- .box -->
</div><!-- .col-md-12 -->
{% endblock %}
{% block custom_js %}
{% include 'partials/daterange.picker.tpl' %}
{% include 'File/Input/container.js.tpl' %}
{% include 'partials/setStatus.tpl' %}
{% include 'partials/editable.tpl' %}
{% include 'partials/confirm.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript">
$vsAdmin.initCheckAll('#form_multi_update_articles', '#chkAllArticles', '.chkArticle');
$("#sticker").sticky({topSpacing: 60, zIndex: 999});

$('#btn-filter-more').click(function() {
    $('#advanced-filter').toggle('slow');
});
$('#order-data').on('change','.order-status',function(){
    var url = "{{ BASE_URL }}order/updatestatus";
    var status = $(this).val();
    $.post(url,{ orderId: $(this).data('id'), value: $(this).val() })
    .done(function(data){
        if(data.status == true) {
            notie.alert(1,data.message, 3);
        }
        else notie.alert(3, data.message,3 );
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});

$('#filter-order-status').on('change', function() {
    var filter = $(this).val();

    $('#orders-list').find('.order-status').each(function(){
        var status = $(this).val();

        if (filter == 1) { // show all
            $('#orders-list tr').toggle(true);
        } else {
            if (filter == 2) { // show order finished
                if (status == {{ constant('VSOrderStatus::FINISHED') }}) {
                    $(this).parents('tr').toggle(true);
                } else {
                    $(this).parents('tr').toggle(false);
                }
            } else { // show order finish yet
                if (status == {{ constant('VSOrderStatus::FINISHED') }}) {
                    $(this).parents('tr').toggle(false);
                } else {
                    $(this).parents('tr').toggle(true);
                }
            }
        }
    });
});

$('#filter-collaborator').on('change', function() {
    var filter = $(this).val();

    $('#orders-list').find('.collaborators').each(function(){
        var id = $(this).data('id');

        if (filter == '') { // show all
            $('#orders-list tr').toggle(true);
        } else {
            if (filter == id) { // show collaborator that selected
                $(this).parents('tr').toggle(true);
            } else { // hide collaborators that not select
                $(this).parents('tr').toggle(false);
            }
        }
    });
});
</script>
{% endblock custom_js %}
