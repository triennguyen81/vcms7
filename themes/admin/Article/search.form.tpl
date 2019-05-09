<form action="{{ MODULE_URL }}search" method="post">
<div class="picker-container row">
    <div class="col-md-3">
        <input name="title" type="text" class="form-control" placeholder="{% lang noedit article_search_title_placeholder = 'Nhập vào tiêu đề' %}" value="{{ REQUEST.get('title') }}" />
    </div>
    {% if SETTING.s(REQUEST.vs(0) ~ '_show_categories', 1) %}
        <div class="col-md-2">
            <select name="categories[]" class="select-categories form-control" data-placeholder="{% lang noedit article_search_categories_placeholder = 'Nhập vào tiêu đề danh mục' %}" multiple="multiple">
            {% for cate in searchingCategories %}
                <option value="{{ cate.getId }}" selected="selected">{{ cate.getTitle }}</option>
            {% endfor %}
            </select>
        </div>
    {% endif %}
    <div class="col-md-2">
        <select name="author" class="select2 form-control">
            <option value="">{% lang article_search_all_authors = 'Tất cả người gửi' %}</option>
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
           <input type="text" placeholder="{% lang noedit article_search_from = 'Từ ngày' %}" class="daterange-picker form-control" name="from" value="{{ REQUEST.get('from') }}"/>
        </div>
    </div>
    <div class="col-md-2">
        <div class="input-group">
            <div class="input-group-addon">
                <i class="fa fa-calendar"></i>
            </div>
            <input type="text" placeholder="{% lang noedit article_search_to = 'Đến ngày' %}" class="daterange-picker form-control" name="to" value="{{ REQUEST.get('to') }}"/>
        </div>
    </div>
    <div class="col-md-1">
        <div class="btn-group">
            <button type="submit" class="btn btn-primary btn-search">{% lang article_search = 'Lọc' %}</button>
            <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="position: absolute;">
                <span class="caret"></span>
                <span class="sr-only">Toggle Dropdown</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-right">
                <li><a href="{{ MODULE_URL }}&category=0" title="{% lang article_filter_cate_empty_title = 'Lọc các bài viết không có danh mục' %}">{% lang article_filter_cate_empty = 'Không có danh mục' %}</a></li>
                {% if SETTING.s(REQUEST.vs(0)~'_status_home',0) %}
                    <li><a href="{{ MODULE_URL }}&status={{ constant('VSArticleStatus::ON_HOME') }}" title="{% lang article_filter_status_home_title = 'Lọc các bài viết hiển thị trên trang chủ' %}">{% lang article_filter_status_home = 'Hiển thị trang chủ' %}</a></li>
                {% endif %}
                {% if SETTING.s(REQUEST.vs(0)~'_status_highlight',0) %}
                    <li><a href="{{ MODULE_URL }}&status={{ constant('VSArticleStatus::HIGHLIGHT') }}" title="{% lang article_filter_status_highlight_title = 'Lọc các bài viết nổi bật' %}">{% lang article_status_highlight = 'Nổi bật' %}</a></li>
                {% endif %}
                <li><a href="{{ MODULE_URL }}&status=0" title="{% lang article_filter_status_disable_title = 'Lọc các bài viết ẩn' %}">{% lang article_filter_status_disable = 'Trạng thái ẩn' %}</a></li>
            </ul>
        </div>
    </div>
</div>
</form>
