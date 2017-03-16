{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datepicker/datepicker3.css">
<style type="text/css">
    #frmDatepicker{position: relative !important;}
    .datepicker .dropdown-menu {position: absolute !important; top: 360px !important; left: 0 !important;}
</style>
{% endblock custom_css %}
<div id="datepicker" class="pull-right col-md-10">
    {% if SETTING.s(REQUEST.vs(0) ~ '_search_box', 1) %}
    <div class="col-md-4">
        <input id="search_title" name="search_title" type="text" class="form-control" placeholder="{% lang noedit article_search_title_placeholder = 'Nhập vào tiêu đề' %}" value="{{ REQUEST.get('title') }}" />
    </div>
    <div class="col-md-3">
        <select id="search_author" class="select2 form-control">
            <option value="">{% lang article_search_all_authors = "Tất cả người gửi" %}</option>
            {% for author in users %}
                <option value="{{ author.getId }}"{{ REQUEST.get('author') == author.getId ? ' selected="selected"' }}>
                    {{ author.getFirstName }}, {{ author.getLastName }}
                </option>
            {% endfor %}
        </select>
    </div>
    <div class="col-md-2">
        <div class="input-group">
            <div class="input-group-addon">
                <i class="fa fa-calendar"></i>
            </div>
           <input type="text" placeholder="{% lang order_form='Từ ngày:'%}" class="form-control" data-provide="datepicker" id="date-out" name="order_from" value="{{ REQUEST.get('order_from') }}"/>
        </div>
    </div>
    <div class="col-md-2">
        <div class="input-group">
            <div class="input-group-addon">
                <i class="fa fa-calendar"></i>
            </div>
            <input type="text" placeholder="{% lang order_to='Đến ngày:'%}" class="form-control" data-provide="datepicker" id="date-in" name="order_to" value="{{ REQUEST.get('order_to') }}"/>
        </div>
    </div>
    <div class="col-md-1">
        <button type="button" class="btn btn-primary btn-search">
        {% lang article_search = 'Lọc' %}
        </button>
    </div>
    {% endif %}
</div>
