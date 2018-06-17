{% set pagingURL = BASE_URL ~ REQUEST.get('vs') %}
{% if paging %}
<nav class="pagination col-md-12">
    {% set currentPage = REQUEST.get('page')?REQUEST.get('page'):1 %}
    {% for key, page in paging %}
        {% if key == 'first' %}
            <a {{ currentPage == 1 ? ' class="active"' }} href="{{ pagingURL }}" title="{{ LANG.t('global_paging_first', 'Trang đầu') }}">
            <i class="fa fa-angle-double-left"></i>
            </a>
        {% elseif key =='last' %}
            <a {{ currentPage == page ? ' class="active"' }} href="{{ pagingURL }}?page={{ page }}" title="{{ LANG.t('global_paging_last', 'Trang cuối') }}">
                <i class="fa fa-angle-double-right"></i>
            </a>
        {% elseif page == '...' %}
            <a href="#">...</a>
        {% else %}
            <a {{ currentPage == page ? ' class="active"' }} href="{{ pagingURL }}{{ page==1?'':'?page='~page }}" title="{{ LANG.t('global_paging_no', 'Trang') }} {{ page }}">
                {{ page }}
            </a>
        {% endif %}
    {% endfor %}
</nav>
<div class="clearfix"></div>
{% endif %}
