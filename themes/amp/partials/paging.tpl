{% set pagingURL = BASE_URL ~ REQUEST.get('vs') %}
{% if paging %}
<nav class="paging">
    {% set currentpage = REQUEST.get('page') %}
    {% for key,page in paging %}
        {% if key == 'first' %}
            <a {{ currentpage == 1 ? ' class="active"' }} href="{{ pagingURL }}?page=1" title="{{ LANG.t('global_paging_first', 'Trang đầu') }}">
            <i class="fa fa-angle-double-left"></i>
            </a>
        {% elseif key =='last' %}
            <a {{ currentpage == page ? ' class="active"' }} href="{{ pagingURL }}?page={{ page }}" title="{{ LANG.t('global_paging_last', 'Trang cuối') }}">
                <i class="fa fa-angle-double-right"></i>
            </a>
        {% elseif page == '...' %}
            <a href="#">...</a>
        {% else %}
            <a {{ currentpage == page ? ' class="active"' }} href="{{ pagingURL }}?page={{ page }}" title="{{ LANG.t('global_paging_no', 'Trang') }} {{ page }}">
                {{ page }}
            </a>
        {% endif %}
    {% endfor %}
</nav>
{% endif %}
