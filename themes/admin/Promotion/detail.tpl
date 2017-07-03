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
                                (<i>{{ LANG.t('promotion_coupon_code_type_'~promotion.typeEntity.getType) }}</i>:
                                <b>{{ promotion.typeEntity.getCode }}</b>){% endif %}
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
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th><a title="{% lang global_sort = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}index&sort=id{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                                    #</a></th>
                                <th>{% lang order_code = "Mã đơn hàng" %}</th>
                                <th style="width: 350px;">{% lang order_user = "Người đặt" %}</th>
                                <th>{% lang order_address = "Địa chỉ" %}</th>
                                <th style="width: 100px;">{% lang order_total = "Tổng cộng" %}</th>
                                <th>
                                    <a title="{% lang global_sort = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}index&sort=created_at{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                                        {% lang order_date = "Ngày đặt hàng" %}
                                    </a>
                                </th>
                                <th style="width: 150px;">
                                    <a title="{% lang global_sort = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}index&sort=status{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                                        {% lang global_status = "Trạng thái" %}
                                    </a>
                                </th>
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
            {% include 'partials/paging.tpl' %}
        </div>
    </div><!-- .box -->
    </div>
{% endblock %}
{% block custom_js %}
{% include 'partials/daterange.picker.tpl' %}
{% include 'partials/filer.tpl' %}
{% include 'partials/setStatus.tpl' %}
{% include 'partials/editable.tpl' %}
{% include 'partials/confirm.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript">
initCheckAll('#form_multi_update_articles', '#chkAllArticles', '.chkArticle');
$("#sticker").sticky({topSpacing: 60, zIndex: 999});

$('#btn-filter-more').click(function() {
    $('#advanced-filter').toggle('slow');
});
</script>
{% endblock custom_js %}
