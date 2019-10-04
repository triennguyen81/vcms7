<form action="{{ MODULE_URL }}index" method="post">
<div class="picker-container row">
    <div class="col-md-12">
        <div class="col-md-3 form-group">
            <input name="search" type="text" class="form-control" placeholder="Nhập tên bài giảng" value="{{ REQUEST.get('title') }}" />
        </div>
        <div class="col-md-3 form-group">
            <select name="categories[]" class="select-subjects form-control" data-placeholder="Nhập môn học" multiple="multiple">
                <option></option>
            </select>
        </div>
        <div class="col-md-2 form-group">
            <select name="teacher_id" class="select2 form-control">
                <option value="">Tất cả giảng viên</option>
                {% for teacher in teachers %}
                    <option value="{{ teacher.getId }}"{{ REQUEST.get('author') == teacher.getId ? ' selected="selected"' }}>
                        {{ teacher.getFirstName }}{{ teacher.getLastName is not empty?', '~teacher.getLastName }}
                    </option>
                {% endfor %}
            </select>
        </div>
        <div class="col-md-3 form-group">
            <div class="btn-group">
                {% if filters is not empty %}
                <a href="{{ MODULE_URL }}" class="btn btn-warning"><i class="fa fa-close"></i> {% lang order_search_cancel = 'Bỏ lọc' %}</a>
                {% endif %}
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
</div>
</form>
