<form action="{{ MODULE_URL }}searchclass" method="post">
<div id="datepicker" class="picker-container pull-right col-md-10">
    {% if SETTING.s(REQUEST.vs(0) ~ '_search_box', 1) %}
    <div class="col-md-4">
        <input id="search_title" name="title" type="text" class="form-control" placeholder="{% lang noedit forum_search_title_placeholder = 'Nhập vào tiêu đề' %}" value="{{ REQUEST.get('title') }}" />
    </div>
    <div class="col-md-1">
        Ngày mở lớp:
    </div>
    <div class="col-md-3">
        <div class="input-group">
            <div class="input-group-addon">
                <i class="fa fa-calendar"></i>
            </div>
            <input id="search_from" readonly name="from" type="text" class="form-control datepicker" value="{{ REQUEST.get('from') }}" placeholder="Từ ngày" />
        </div>
    </div>
    <div class="col-md-3">
        <div class="input-group">
            <div class="input-group-addon">
                <i class="fa fa-calendar"></i>
            </div>
            <input id="search_to" readonly name="to" type="text" class="form-control datepicker" value="{{ REQUEST.get('to') }}" placeholder="Đến ngày" />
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
