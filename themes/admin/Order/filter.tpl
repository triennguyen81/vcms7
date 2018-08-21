<div class="col-md-12">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-filter text-light-blue"></i>
            <h3 class="box-title">{% lang order_filter = 'Bộ lọc' %}</h3>
            <div class="btn-group btn-group-xs pull-right">
                <button class="btn btn-default" data-widget="collapse"><i class="fa fa-minus"></i></button>
            </div>
        </div>
        <div class="box-body">
            <form action="{{ MODULE_URL }}search" method="post">
            <div class="picker-container row">
                <div class="col-md-3">
                    <input name="search" type="text" class="form-control" placeholder="{% lang noedit order_search_keyword_placeholder = 'ID, Mã, Tên, Email, Điện thoại, Địa chỉ' %}" value="{{ REQUEST.get('search') }}" />
                </div>
                <div class="col-md-2">
                    <div class="vs-select-list">
                        <label>{% lang order_search_status = 'Chọn trạng thái' %} ({{ REQUEST.get('status')|length }})</label>
                        <ul>
                            {% for status, statusText in constant('VSOrderStatus::STATUS') %}
                            <li><input{{ status in REQUEST.get('status')?' checked' }} name="status[]" value="{{ status }}" type="checkbox" class="minimal"> {{ LANG.t('order_status_'~status, statusText) }}</li>
                            {% endfor %}
                        </ul>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="input-group">
                        <div class="input-group-addon">
                            <i class="fa fa-calendar"></i>
                        </div>
                       <input autocomplete="off" type="text" placeholder="{% lang noedit article_search_from = "Từ ngày" %}" class="datepicker form-control" name="from" value="{{ REQUEST.get('from') }}"/>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="input-group">
                        <div class="input-group-addon">
                            <i class="fa fa-calendar"></i>
                        </div>
                        <input autocomplete="off" type="text" placeholder="{% lang noedit article_search_to = "Đến ngày" %}" class="datepicker form-control" name="to" value="{{ REQUEST.get('to') }}"/>
                    </div>
                </div>
                <div class="col-md-1">
                    <div class="btn-group">
                        <button type="submit" class="btn btn-primary btn-search"><i class="fa fa-filter"></i> {% lang article_search = 'Lọc' %}</button>
                    </div>
                </div>
            </div>
            </form>
        </div>
    </div>
</div>
