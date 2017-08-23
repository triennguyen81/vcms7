{% extends 'layout.tpl' %}
{% block header %}{% lang pos_index_header = 'Quản lý cửa hàng' %}{% endblock %}
{% block body %}
<div class="col-lg-12">
    <div class="box box-info">
        <div class="box-header">
            <i class="fa fa-bar-chart-o text-light-blue"></i>
            <h3 class="box-title">{% lang pos_report_title = 'Thống kê' %}</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-lg-2 form-group">
                        <label>Cửa hàng</label>
                        <select class="form-control vs-select">
                            <option value="">Tất cả</option>
                            {% for pos in poss %}
                            <option value="{{ pos.getId }}">{{ pos.getTitle }}</option>
                            {% endfor %}
                        </select>
                    </div>
                    <div id="accounting-date-range">
                        <div class="col-lg-2 form-group">
                            <label>{% lang accounting_view_transaction_from = 'Từ ngày' %}</label>
                            <div class="input-group">
                                <div class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </div>
                               <input name="from" value="{{ dateFrom }}" class="date-picker form-control" type="text" placeholder="{% lang noedit accounting_transaction_date_today = "Hôm nay" %}" />
                            </div>
                        </div>
                        <div class="col-lg-2 form-group">
                            <label>{% lang accounting_view_transaction_to = 'Đến ngày' %}</label>
                            <div class="input-group">
                                <div class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </div>
                               <input name="to" value="{{ dateTo }}" type="text" placeholder="{% lang noedit accounting_transaction_date_today = "Hôm nay" %}" class="date-picker form-control" name="date" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    
                </div>
            </div>
        </div><!-- .box-body -->
    </div><!-- .box -->
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
{% endblock custom_js %}
