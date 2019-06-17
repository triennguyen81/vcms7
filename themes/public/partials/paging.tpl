{% set pagingURL = BASE_URL ~ REQUEST.get('vs') %}
{% if PAGING.hasBuilt %}
<nav class="pagination col-md-12">
    {% for key, page in PAGING.getElements %}
        {% if key == 'first' %}
            <a {{ PAGING.getCurrentPage == 1 ? ' class="active"' }} href="{{ pagingURL }}" title="{{ LANG.t('global_paging_first', 'Trang đầu') }}">
            <i class="fa fa-angle-double-left"></i>
            </a>
        {% elseif key =='last' %}
            <a {{ PAGING.getCurrentPage == page ? ' class="active"' }} href="{{ pagingURL }}?page={{ page }}" title="{{ LANG.t('global_paging_last', 'Trang cuối') }}">
                <i class="fa fa-angle-double-right"></i>
            </a>
        {% elseif page == '...' %}
            <a href="#">...</a>
        {% else %}
            <a {{ PAGING.getCurrentPage == page ? ' class="active"' }} href="{{ pagingURL }}{{ page==1?'':'?page='~page }}" title="{{ LANG.t('global_paging_no', 'Trang') }} {{ page }}">
                {{ page }}
            </a>
        {% endif %}
    {% endfor %}
</nav>
<div class="clearfix"></div>
{% endif %}
