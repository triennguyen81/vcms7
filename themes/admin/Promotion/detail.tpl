{% extends 'layout.tpl' %}
{% block custom_css %}
<style type="text/css">
.promotion-info h5 { padding: 5px; }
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
            <div class="promotion-info col-md-5">
                <h5 class="bg-aqua-active">{% lang promotion_detail = "Chi tiết chương trình" %}</h5>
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
                    <dt>{% lang promotion_total_order = "Tổng đơn hàng" %}:</dt><dd>{{ LANG.t('promotion_type_'~promotion.getType, constant("VSPromotionType::TYPE["~promotion.getType~"]")) }}</dd>
                    <dt>{% lang promotion_order_in_progress = "Đang xử lý" %}:</dt><dd>{{ promotion.start.format('d/m/Y H:i') }}</dd>
                    <dt>{% lang promotion_order_finished = "Hoàn tất giao dịch" %}:</dt><dd>{{ promotion.end.format('d/m/Y H:i') }}</dd>
    				<dt>{% lang promotion_order_total = "Tổng giá trị đơn hàng" %}:</dt><dd>{{ promotion.getMinValue|number_format }} {% lang global_currency = "đ" %}</dd>
    			</dl>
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
