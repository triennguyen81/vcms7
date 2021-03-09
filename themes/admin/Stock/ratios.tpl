{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock %}

{% block header %}{% lang stock_ratios_header = 'Stock code ratios' %}{% endblock %}

{% block body %}
<div class="col-md-12" style="max-width:1200px">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            {% if code is not empty %}<h3 class="box-title">{{ code.getCode }}: {{ code.getClientName }} - {{ report.getYear }} report</h3>{% endif %}
            <div class="col-md-4 box-tools pull-right">
                <form method="post" action="{{ MODULE_URL }}searchcode">
                    <div class="form-inline pull-right">
                        <div class="input-group">
                            <input name="keyword" class="form-control" placeholder="{% lang noedit stock_code_search_placeholder = 'Nhập mã chứng khoán cần tìm' %}" value="{{ REQUEST.get('code') }}" />
                            <span class="input-group-btn">
                                <button class="btn btn-default"><i class="fa fa-search"></i></button>
                            </span>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <form action="{{ MODULE_URL }}saveratios" method="post">
            <div class="box-body table-responsive">
                <table class="table table-responsive table-hover table-striped">
                    <tr>
                        <th>Name</th>
                        <th>Base ratios</th>
                        <th style="width: 100px">Operators</th>
                        <th>
                            Points
                            <button class="btn btn-primary pull-right"><i class="fa fa-save"></i> Lưu</button>
                        </th>
                    </tr>
                {% for key, ratio in ratios %}
                    {% if key|length < 2 %}<tr><td colspan="5"><strong>Income Statement</strong></td></tr>
                    {% else %}<tr>
                        <td>{{ ratio }}</td>
                        <td>{{ (report.getByKey(key)|number_format(4))*100 }}%</td>
                        <td>
                            <select name="operators[{{ key }}]" class="form-control">
                                <option value="=" {{ config['operators'][key] == '='?'selected' }}>=</option>
                                <option value="<" {{ config['operators'][key] == '<'?'selected' }}>&lt;</option>
                                <option value=">" {{ config['operators'][key] == '>'?'selected' }}>&gt;</option>
                                <option value="<=" {{ config['operators'][key] == '<='?'selected' }}>&lt;=</option>
                                <option value=">=" {{ config['operators'][key] == '>='?'selected' }}>&gt;=</option>
                            </select>
                        </td>
                        <td><input name="points[{{ key }}]" type="text" class="form-control" value="{{ config['points'][key] is not empty?config['points'][key]:1 }}"></td>
                    </tr>
                    {% endif %}
                {% endfor %}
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

{% endblock %}
