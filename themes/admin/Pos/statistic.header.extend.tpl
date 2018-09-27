<div id="pos-header-options">
    <div class="row">
        <div class="col-lg-4 col-md-5 col-sm-5 col-xs-6 form-group">
            <div class="input-group">
                <div class="input-group-addon">
                    {% lang pos_title = 'Cửa hàng' %}:
                </div>
                <select data-placeholder="{% lang pos_view_all = 'Tất cả' %}" id='pos-view-pos' class="form-control vs-select">
                    <option value="0">{% lang pos_view_all = 'Tất cả' %}</option>
                    {% if pos.getId %}<option value="{{ pos.getId }}" selected>{{ pos.getTitle }}</option>{% endif %}
                </select>
            </div>
        </div>
        <div class="col-lg-4 col-md-5 col-sm-5 col-xs-6 form-group">
            <div class="input-group">
                <div class="input-group-addon">
                     <i class="fa fa-calendar"></i>
                </div>
               <input id="pos-view-date" class="form-control" type="text" placeholder="{% lang noedit accounting_transaction_date_today = 'Hôm nay' %}" />
            </div>
        </div>
    </div>
</div>
<div id="pos-target-message">
{% set saleTotal = saleStatistic.sales.total %}
{% set saleTarget = saleStatistic.totalSaleTargetByDateRange(dateRange) %}
{% if saleTotal < saleTarget %}
<div class="alert alert-warning alert-dismissible">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
    <h4><i class="icon fa fa-warning"></i> {% lang pos_sale_warning = 'Cảnh báo!' %}</h4>
    <p>{% lang pos_sale_warning_message = 'Bạn đang không đạt chỉ tiêu! Vui lòng xem chi tiết ở ô doanh số.' %}</p>
</div>
{% elseif saleTotal > saleTarget %}
<div class="alert alert-info alert-dismissible">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
    <h4><i class="icon fa fa-check"></i> {% lang pos_sale_success = 'Chúc mừng!' %}</h4>
    <p>{% lang pos_sale_success_message = 'Bạn đã đạt chỉ tiêu.' %}</p>
</div>
{% endif %}
</div>
