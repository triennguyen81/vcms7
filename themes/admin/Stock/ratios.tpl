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
            <div class="col-md-6 pull-right">
                <form method="post" action="{{ MODULE_URL }}coderatio">
                    <div class="row">
                        <div class="col-md-5 form-group">
                            <select name="year" class="form-control">
                                {% for i in 2004..now|date('Y') %}
                                <option value="{{ i }}">{{ i }}</option>
                                {% endfor %}
                            </select>
                        </div>
                        <div class="col-md-7 form-group">
                            <div class="pull-right input-group">
                                <input name="code" class="form-control" placeholder="{% lang noedit stock_code_search_placeholder = 'Nhập mã chứng khoán cần tìm' %}" value="{{ REQUEST.get('code') }}" />
                                <span class="input-group-btn">
                                    <button class="btn btn-default"><i class="fa fa-search"></i></button>
                                </span>
                            </div>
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
                        <th class="text-right">Ratios</th>
                        <th style="width: 100px">Operators</th>
                        <th>
                            Compare Values
                            <button class="btn btn-primary pull-right"><i class="fa fa-save"></i> Lưu</button>
                        </th>
                        <th>
                            Points
                            <button class="btn btn-primary pull-right"><i class="fa fa-save"></i> Lưu</button>
                        </th>
                    </tr>
                {% for key, ratio in ratios %}
                    {% if key|length < 2 %}<tr><td colspan="5"><strong>Income Statement</strong></td></tr>
                    {% else %}<tr>
                        <td>{{ ratio }}</td>
                        <td class="text-right">{{ report.displayByKey(key) }}</td>
                        <td>
                            <select name="operators[{{ key }}]" class="form-control">
                                <option value="=" {{ config['operators'][key] == '='?'selected' }}>=</option>
                                <option value="<" {{ config['operators'][key] == '<'?'selected' }}>&lt;</option>
                                <option value=">" {{ config['operators'][key] == '>'?'selected' }}>&gt;</option>
                                <option value="<=" {{ config['operators'][key] == '<='?'selected' }}>&lt;=</option>
                                <option value=">=" {{ config['operators'][key] == '>='?'selected' }}>&gt;=</option>
                            </select>
                        </td>
                        <td><input name="values[{{ key }}]" type="text" class="form-control" value="{{ config['values'][key] is not empty?config['values'][key]:1 }}"></td>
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
