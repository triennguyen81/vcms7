{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock %}
{% block header %}{% lang seoservice_index_header = "Xem báo giá" %} {% endblock %}
{% block body %}
<div class="col-md-12">
    <form action="{{ MODULE_URL }}MultiUpdate" method="post">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang seoservice_quotation = "Bảng báo giá từ khoá" %}</h3>
            <div class="pull-right">
                <select id="quotation-time" style="width: 140px;" class="vs-select" name="quotation_time">
                    <option value="0">{% lang seoservice_select_quotation_time = "Chọn lần báo giá" %}</option>
                    {% for quotationTime in quotationTimes %}
                    <option value="{{ quotationTime }}">{{ quotationTime }}</option>
                    {% endfor %}
                </select>
                <a class="btn btn-primary" href="{{ MODULE_URL }}downloadquotation/{{ website.getId }}/{{ (prices|first).getTime }}"><i class="fa fa-download"></i> Tải báo giá</a>
            </div>
        </div>
        <div class="box-body table-responsive no-padding">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-6">
                        <div class="info-box">
                            <div class="info-box-icon bg-yellow">
                                <i class="fa fa-user"></i>
                            </div>
                            <div class="info-box-content">
                                <span class="info-box-text">{{ client.getName }}</span>
                                <i class="fa fa-envelope text-yellow"></i> {{ client.getEmail }}<br />
                                <i class="fa fa-phone text-yellow"></i> {{ client.getPhone }}<br />
                                <i class="fa fa-map-marker text-yellow"></i> {{ client.getAddress }}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-box">
                            <div class="info-box-icon bg-aqua">
                                <i class="fa fa-globe"></i>
                            </div>
                            <div class="info-box-content">
                                <span class="info-box-text">{{ website.getName }}</span>
                                <i class="fa fa-link text-aqua"></i> {{ website.getDomain }}
                            </div>
                        </div>
                    </div>
                </div>
                <table id="table-quotation" class="table table-responsive table-hover table-striped">
                    <thead>
                        <tr>
                            <th style="width: 20px"><input name="chkAll" class="minimal" type="checkbox"></th>
                            <th>{% lang seoservice_quotation_keyword = "Từ khoá" %}</th>
                            <th>{% lang seoservice_quotation_volume = "Lượng tìm kiếm" %}</th>
                            <th>{% lang seoservice_quotation_cpc = "CPC" %}</th>
                            <th>{% lang seoservice_quotation_difficulty = "Độ khó" %}</th>
                            <th>{% lang seoservice_quotation_position = "Vị trí hiện tại" %}</th>
                            <th>{% lang seoservice_quotation_position_price10 = "Top 10" %}</th>
                            <th>{% lang seoservice_quotation_position_price5 = "Top 5" %}</th>
                            <th>{% lang seoservice_quotation_m10 = "Duy trì Top 10" %}</th>
                            <th>{% lang seoservice_quotation_m5 = "Duy trì Top 5" %}</th>
                        </tr>
                    </thead>
                    <tbody>
                        {% for price in prices %}
                        <tr>
                            <td>
                                <input name="chkId[]" class="minimal chk_file_types_item" type="checkbox" value="{{ menu.getId }}">
                            </td>
                            <td>{{ price.keyword.getKeyword }}</td>
                            <td style="text-align:right;">{{ price.getVolume|number_format }}</td>
                            <td style="text-align:right;">{{ price.getCpc|number_format }}</td>
                            <td style="text-align:right;">{{ price.getDifficulty*2 }}</td>
                            <td style="text-align:right;">{{ price.getPosition }}</td>
                            <td style="text-align:right;">{{ price.getPositionPrice|number_format }} đ</td>
                            <td style="text-align:right;">{{ price.priceAtPosition(5)|number_format }} đ</td>
                            <td style="text-align:right;">{{ price.maintainPrice|number_format }} đ</td>
                            <td style="text-align:right;">{{ price.maintainPrice(5)|number_format }} đ</td>
                        </tr>
                        {% endfor %}
                    </tbody>
                </table>
            </div>
        </div><!-- .box-body -->
        <div class="box-footer">
            <div class="btn-group">
                <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_button_delete_title = "Xóa hết các mục đã chọn" %}"><i class="fa fa-remove"></i> {% lang global_button_delete = "Xóa" %}</button>
            </div>
            {% include 'partials/paging.tpl' %}
        </div>
    </div><!-- .box-info -->
    </form>
</div>
{% endblock %}
{% block custom_js %}
<script type="text/javascript">
$('#quotation-time').change(function(){
    if($(this).val() > 1) {
        window.location.href='{{ MODULE_URL }}viewquotation/{{ website.getId }}/'+$(this).val();
    }
});
</script>
{% endblock %}
