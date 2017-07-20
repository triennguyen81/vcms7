<form action="{{ MODULE_URL }}search" method="post">
<div class="picker-container pull-right col-md-10">
    {% if SETTING.s(REQUEST.vs(0) ~ '_search_box', 1) %}
    <div class="col-md-4">
        <input name="title" type="text" class="form-control" placeholder="{% lang noedit article_search_title_placeholder = 'Nhập vào tiêu đề' %}" value="{{ REQUEST.get('title') }}" />
    </div>
    <div class="col-md-3">
        <select name="author" class="select2 form-control">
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
           <input type="text" placeholder="{% lang noedit article_search_from = "Từ ngày" %}" class="datepicker form-control" name="from" value="{{ REQUEST.get('from') }}"/>
        </div>
    </div>
    <div class="col-md-2">
        <div class="input-group">
            <div class="input-group-addon">
                <i class="fa fa-calendar"></i>
            </div>
            <input type="text" placeholder="{% lang noedit article_search_to = "Đến ngày" %}" class="datepicker form-control" name="to" value="{{ REQUEST.get('to') }}"/>
        </div>
    </div>
    <div class="col-md-1">
        <button type="submit" class="btn btn-primary btn-search">
        {% lang article_search = 'Lọc' %}
        </button>
    </div>
    {% endif %}
</div>
</form>
