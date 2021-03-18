{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock %}

{% block header %}{% lang stock_code_header = 'Danh sách công ty niêm yết' %}{% endblock %}

{% block body %}
<div class="box box-info">
    <div class="box-header width-border">
        <i class="fa fa-bars text-light-blue"></i>
        <h3 class="box-title">{% lang stock_code_header = 'Danh sách công ty niêm yết' %}</h3>
        <div class="col-md-8 box-tools pull-right">
            <form method="post" action="{{ MODULE_URL }}searchcode">
                <div class="form-inline col-md-12 pull-right ">
                <label for="type">Tìm theo: </label>
                <select name="type" class="form-control" id="type">
                    <option value="1" {{ REQUEST.get('type') == 1 ? 'selected' }}>Mã</option>
                    <option value="2" {{ REQUEST.get('type') == 2 ? 'selected' }}>Tên</option>
                </select>
                <div class="input-group col-md-9">
                    <input name="keyword" class="form-control" placeholder="{% lang noedit credential_search_placeholder = 'Nhập vào từ khoá cần tìm' %}" value="{{ REQUEST.get('keyword') }}" />
                    <span class="input-group-btn">
                        <button class="btn btn-default"><i class="fa fa-search"></i></button>
                    </span>
                </div>
                </div>
            </form>
        </div>
    </div>
    <div class="box-body table-responsive">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th style="width: 20px">
                        ID
                    </th>
                    <th>{% lang global_code = 'Mã' %}</th>
                    <th>{% lang global_description = 'Mô tả' %}</th>
                    <th>{% lang global_name = 'Tên' %}</th>
                    <th>{% lang global_name_en = 'Tên tiếng anh' %}</th>
                </tr>
                {% for item in stockCodes %}
                    <tr>
                        <td>{{ item.getId }}</td>
                        <td>{{ item.getCode }}</td>
                        <td>{{ item.getDescription }}</td>
                        <td>{{ item.getClientName }}</td>
                        
                        <td>
                            {{ item.getClientNameEn }}
                        </td>
                        
                    </tr>
                {% endfor %}
            </table>
        </div><!-- .box-body -->
        <div class="box-footer">
            
            {% include 'partials/paging.tpl' %}
        </div><!-- .box-footer -->
    </div>
{% endblock %}

{% block custom_js %}

{% endblock %}
