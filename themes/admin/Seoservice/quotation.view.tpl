{% extends 'layout.tpl' %}
{% block custom_css %}
<style type="text/css">
.position-check { padding-left: 15px; }
</style>
{% endblock %}
{% block header %}{% lang seoservice_index_header = 'Xem báo giá' %} {% endblock %}
{% block body %}
<div class="col-md-12">
    <form action="{{ MODULE_URL }}MultiUpdate" method="post">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang seoservice_quotation = 'Bảng báo giá từ khoá' %}</h3>
            <div class="pull-right">
                <select id="quotation-time" style="width: 140px;" class="vs-select" name="quotation_time">
                    <option value="0">{% lang seoservice_select_quotation_time = 'Chọn lần báo giá' %}</option>
                    {% for item in quotationTimes %}
                    <option value="{{ item }}">Lần {{ item }}</option>
                    {% endfor %}
                </select>
                <div class="btn-group">
                    <a class="btn btn-primary" href="{{ MODULE_URL }}downloadquotation/{{ website.getId }}/{{ (prices|first).getTime }}"><i class="fa fa-download"></i> {% lang seoservice_quotation_download = 'Tải' %}</a>
                    <a class="btn btn-warning" href="{{ MODULE_URL }}requestreviewquotation/{{ website.getId }}/{{ (prices|first).getTime }}" title="Gửi yêu cầu xét duyệt"><i class="fa fa-check"></i> {% lang seoservice_quotation_request_review = 'Yêu cầu duyệt' %}</a>
                </div>
            </div>
        </div>
        <div class="box-body table-responsive">
            <div class="form-group">
                <label>{% lang seoservice_view_position = 'Hiển thị vị trí' %}:</label>
                {% for i in 0..9 %}
                <span class="position-check"><input{{ i in checkedPositions? ' checked' }} type="checkbox" class="position-check-item minimal" name="position[]" value="{{ i }}" /> Top {{ i }}</span>
                {% endfor %}
            </div>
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
                        <th>{% lang seoservice_quotation_keyword = 'Từ khoá' %}</th>
                        <th>{% lang seoservice_quotation_volume = 'Lượng tìm kiếm' %}</th>
                        <th>{% lang seoservice_quotation_cpc = 'CPC' %}</th>
                        <th>{% lang seoservice_quotation_difficulty = 'Độ khó' %}</th>
                        <th>{% lang seoservice_quotation_position = 'Vị trí hiện tại' %}</th>
                        <th>{% lang seoservice_quotation_position_price10 = 'Top 10' %}</th>
                        {% for checkedPosition in checkedPositions %}
                        <th>{% lang seoservice_quotation_position_price = 'Top' %} {{ checkedPosition }}</th>
                        {% endfor %}
                        <th>{% lang seoservice_quotation_m10 = 'Duy trì Top 10' %}</th>
                        {% for checkedPosition in checkedPositions %}
                        <th>{% lang seoservice_quotation_m = 'Duy trì top' %} {{ checkedPosition }}</th>
                        {% endfor %}
                    </tr>
                </thead>
                <tbody>
                    {% for price in prices %}
                    {% set isChecking = (REQUEST.get('google') is not empty and price.getPosition is empty) %}
                    <tr>
                        <td>
                            <input name="chkId[]" class="minimal chk_file_types_item" type="checkbox" value="{{ menu.getId }}">
                        </td>
                        <td>{{ price.keyword.getKeyword }}</td>
                        <td style="text-align:right;">{{ price.getVolume|number_format }}</td>
                        <td style="text-align:right;">{{ price.getCpc|number_format }}</td>
                        <td style="text-align:right;">{{ price.getDifficulty*2 }}</td>
                        <td style="text-align:right;"{% if isChecking %} class="rank-checking" data-id="{{ price.getId }}"{% endif %}>{% if isChecking %}<img src="{{ ADMIN_THEME_URL }}Seoservice/assets/img/vs-spinner-loading-200px.svg" width="40" />{% else %}{{ price.getPosition }}{% endif %}</td>
                        <td style="text-align:right;"{% if isChecking %} id="price-{{ price.getId }}-10"{% endif %}>{% if isChecking %}<img src="{{ ADMIN_THEME_URL }}Seoservice/assets/img/vs-spinner-loading-200px.svg" width="40" />{% else %}{{ price.getPositionPrice|number_format }} đ{% endif %}</td>
                        {% for checkedPosition in checkedPositions %}
                        <td style="text-align:right;">{{ price.priceAtPosition(checkedPosition)|number_format }} đ</td>
                        {% endfor %}
                        <td style="text-align:right;">{{ price.maintainPrice|number_format }} đ</td>
                        {% for checkedPosition in checkedPositions %}
                        <td style="text-align:right;">{{ price.maintainPrice(checkedPosition)|number_format }} đ</td>
                        {% endfor %}
                    </tr>
                    {% endfor %}
                </tbody>
            </table>
        </div><!-- .box-body -->
        <div class="box-footer">
            <div class="btn-group">
                <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_button_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i> {% lang global_button_delete = 'Xóa' %}</button>
            </div>
            {% include 'partials/paging.tpl' %}
        </div>
    </div><!-- .box-info -->
    </form>
</div>
{% endblock %}
{% block custom_js %}
<script>
$(document).ready(function() {
    console.log(document.write("<font class=spy2>:<\/font>"+(SixOneOneFive^One0One)+(ThreeEightSevenTwo^TwoSevenSix)+(One9ThreeOne^TwoNineSeven)+(ZeroEightZeroZero^Zero0Two)));
    $('.rank-checking').each(function(){
        var $object = $(this);
        var $url = '{{ MODULE_URL }}rankingcheck';
        // $object.html('');
        $vsAdmin.post($url, {
            data: {
                id: $(this).data('id'),
                google: '{{ REQUEST.get('google') }}',
                language: '{{ REQUEST.get('language') }}'
            },
            success: function($response) {
                $object.text($response.position);
            },
            fail: function($response) {
                $object.html('<i class="fa fa-close text-red"></i>');
            }
        });
    });
});
$('.position-check-item').on('ifChecked ifUnchecked', function() {
    window.location.href = '{{ MODULE_URL }}viewquotation/{{ website.getId }}/{{ quotationTime }}/&'+$('.position-check-item').serialize();
});

$('#quotation-time').change(function(){
    if($(this).val() > 1) {
        window.location.href='{{ MODULE_URL }}viewquotation/{{ website.getId }}/'+$(this).val();
    }
});
</script>
{% endblock %}
