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
            <input id="search_from" readonly name="search_from" type="text" class="form-control datepicker" value="{{ REQUEST.get('from') }}"/>
        </div>
    </div>
    <div class="col-md-2">
        <div class="input-group">
            <div class="input-group-addon">
                <i class="fa fa-calendar"></i>
            </div>
            <input id="search_to" readonly name="search_to" type="text" class="form-control datepicker" value="{{ REQUEST.get('to') }}"/>
        </div>
    </div>
    <div class="col-md-1">
        <button type="button" class="btn btn-primary btn-search">
        {% lang article_search = 'Lọc' %}
        </button>
    </div>
    {% endif %}
</div>
