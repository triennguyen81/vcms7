{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock %}

{% block header %}{% lang stock_ratios_header = 'Stock code ratios' %}{% endblock %}

{% block body %}
<div class="col-md-12">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-sort-alpha-asc text-purple"></i>
            <h3 class="box-title">Các mã hàng đầu</h3>
            
            <div class="col-md-6 pull-right text-right">
                <a href="{{ MODULE_URL }}rebuildratioindex" class="btn btn-primary">Rebuild</a>
            </div>
        </div>
        <div class="box-body">
            <div class="row">
            {% for item in topCode %}
            {% if loop.index % 10 == 0 %}
                    </div><div class="row">
            {% endif %}
                    <div class="col-md-1">
                        {{item.code}}({{item.point}})
                    </div>
            {% endfor %}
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
                <table class="table table-responsive table-hover table-striped">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th class="text-right">Ratios</th>
                            <th style="width: 100px">Operators</th>
                            <th>
                                Compare Values
                            </th>
                            <th>
                                Points
                            </th>
                            <th>Results</th>
                        </tr>
                    </thead>
                    <tbody>
                {% for key, ratio in ratios %}
                    {% if key|length < 2 %}<tr><td colspan="6"><strong>Income Statement</strong></td></tr>
                    {% else %}<tr>
                        <td>{{ ratio }}</td>
                        <td class="text-right">{{ report.displayByKey(key) }}</td>
                        <td>
                            <select name="operators[{{ key }}]" class="form-control">
                                <option value="==" {{ config['operators'][key] == '='?'selected' }}>=</option>
                                <option value="<" {{ config['operators'][key] == '<'?'selected' }}>&lt;</option>
                                <option value=">" {{ config['operators'][key] == '>'?'selected' }}>&gt;</option>
                                <option value="<=" {{ config['operators'][key] == '<='?'selected' }}>&lt;=</option>
                                <option value=">=" {{ config['operators'][key] == '>='?'selected' }}>&gt;=</option>
                            </select>
                        </td>
                        <td><input name="values[{{ key }}]" type="number" class="form-control" value="{{ config['values'][key] is not empty?config['values'][key]:0 }}"></td>
                        <td><input name="points[{{ key }}]" type="number" class="form-control" value="{{ config['points'][key] is not empty?config['points'][key]:0 }}"></td>
                        <td>{{ report.calculatePointByKey(key) }}</td>
                    </tr>
                    {% endif %}
                {% endfor %}
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" class="text-right"><b>Tổng điểm:</b></td>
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
<script>
$('#select-year').change(function() {
    $('#frm-search').submit();
});
</script>
{% endblock %}
