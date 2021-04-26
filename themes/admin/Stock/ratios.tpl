{% extends 'layout.tpl' %}
{% block custom_css %}
<style>
.formula-template { display: none; }
</style>
{% endblock %}

{% block header %}{% lang stock_ratios_header = 'Stock code ratios' %}{% endblock %}

{% block body %}
<div class="col-md-12">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-sort-alpha-asc text-purple"></i>
            <h3 class="box-title">Các mã hàng đầu</h3>
            
            <div class="col-md-6 pull-right text-right">
                <div class="btn-group">
                    <a href="{{ MODULE_URL }}rebuildratioindex" class="btn btn-primary"><i class="fa fa-gears"></i> Rebuild</a>
                    <a href="{{ MODULE_URL }}crawlgeneralinfo&refresh=1" class="btn btn-primary"><i class="fa fa-download"></i> Crawl</a>
                </div>
            </div>
        </div>
        <div class="box-body">
            <div class="row">
            {% for item in topCodes %}
                <div class="col-md-2">
                    {{ item.getCode }} ({{ item.getPoint }} - PE: {{ item.getPe|number_format(2) }})
                </div>
            {% endfor %}
            </div>
        </div>
    </div>
</div>
<div class="col-md-12" style="max-width:1200px">
    <div class="box box-info">
        <div class="box-header width-border">
            <div class="row">
                <div class="col-md-6">
                    <i class="fa fa-bars text-light-blue"></i>
                    {% if code is not empty %}<h3 class="box-title">{{ code.getCode }}: {{ code.getClientName }} - {{ report.getYear }} report</h3>{% endif %}
                </div>
                <div class="col-md-6">
                    <form id="frm-search" method="post" action="{{ MODULE_URL }}coderatio">
                        <div class="row">
                            <div class="col-md-5 form-group">
                                <select id="select-year" name="year" class="form-control">
                                    {% for i in 2004..now|date('Y') %}
                                    <option value="{{ i }}" {{ i == year ? 'selected' }}>{{ i }}</option>
                                    {% endfor %}
                                </select>
                            </div>
                            <div class="col-md-7 form-group">
                                <div class="pull-right input-group">
                                    <input name="code" class="form-control" placeholder="{% lang noedit stock_code_search_placeholder = 'Nhập mã chứng khoán cần tìm' %}" value="{{ code.getCode }}" />
                                    <span class="input-group-btn">
                                        <button class="btn btn-default"><i class="fa fa-search"></i></button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <form action="{{ MODULE_URL }}saveratios" method="post">
            <div class="box-body table-responsive">
                <div class="row">
                    <div class="order-info col-md-4">
                        <h5 class="bg-aqua-active" style="padding: 5px 10px"><b>Thông tin cổ phiếu</b></h5>
                        <dl class="dl-horizontal">
                            <dt>Giá hiện tại:</dt><dd><h3 style="margin-top:0" class="text-purple"><b>{{ code.getCurrentPrice }}</b></h3></dd>
                            <dt>KLCP đang lưu hành:</dt><dd>{{ code.getCurrentStock|number_format }}</dd>
                            <dt>EPS:</dt><dd>{{ (code.getEPS / 1000)|number_format(2) }}</dd>
                            <dt>PE:</dt><dd>{{ (code.getPE * 1000)|number_format(2) }}</dd>
                        </dl>
                    </div>
                </div>
                <table class="table table-bordered table-hover table-striped">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th class="text-right">Ratios</th>
                            <th>Operators</th>
                            <th style="width: 200px">Compare values</th>
                            <th style="width: 200px">Points</th>
                            <th></th>
                            <th>Results</th>
                        </tr>
                    </thead>
                    <tbody>
                {% for key, ratio in ratios %}
                    {% if key|length < 2 %}<tr><td colspan="7"><strong>Income Statement</strong></td></tr>
                    {% else %}<tr>
                        <td>{{ ratio }}</td>
                        <td class="text-right">{{ report.displayByKey(key) }}</td>
                        <td>
                            <select name="{{ key }}[operator]" class="form-control">
                                <option value="==" {{ config[key]['operator'] == '='?'selected' }}>=</option>
                                <option value="<" {{ config[key]['operator'] == '<'?'selected' }}>&lt;</option>
                                <option value=">" {{ config[key]['operator'] == '>'?'selected' }}>&gt;</option>
                                <option value="<=" {{ config[key]['operator'] == '<='?'selected' }}>&lt;=</option>
                                <option value=">=" {{ config[key]['operator'] == '>='?'selected' }}>&gt;=</option>
                            </select>
                        </td>
                        <td colspan="2">
                            <table class="table table-hover">
                                <tbody class="{{ key }}-body">
                                    {% set index = 0 %}
                                    {% for configKey, configValue in config[key]['values'] %}
                                    {% set index = loop.index %}
                                    <tr>
                                        <td><input name="{{ key }}[values][{{ configKey }}]" type="text" class="form-control" value="{{ configValue is not empty ? configValue:0 }}"></td>
                                        <td><input name="{{ key }}[points][{{ configKey }}]" type="number" class="form-control" value="{{ config[key]['points'][configKey] is not empty ? config[key]['points'][configKey]:0 }}"></td>
                                        <td><button type="button" class="btn-remove btn btn-xs btn-default"><i class="fa fa-close"></i></button></td>
                                    </tr>
                                    {% endfor %}
                                </tbody>
                            </table>
                        </td>
                        <td class="text-center"><button data-key="{{ key }}" data-length="{{ config[key]['values']|length }}" type="button" class="btn-plus btn btn-xs btn-info"><i class="fa fa-plus"></i></button></td>
                        <td>{{ report.calculatePointByKey(key) }}</td>
                    </tr>
                    {% endif %}
                {% endfor %}
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="6" class="text-right"><b>Tổng điểm:</b></td>
                            <td><b class="text-red">{{ report.totalPoint }}</b></td>
                        </tr>
                    </tfoot>
                </table>
            </div><!-- .box-body -->
            <div class="box-footer">
                <button class="btn btn-primary pull-right"><i class="fa fa-save"></i> Lưu</button>
            </div><!-- .box-footer -->
        </form>
    </div>
</div>
{% endblock %}

{% block custom_js %}
{% include 'Stock/ratios.formula.template.tpl' %}
<script>
$('#select-year').change(function() {
    $('#frm-search').submit();
});
</script>
{% endblock %}
