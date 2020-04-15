{% set pagingURL = BASE_URL ~ REQUEST.get('vs') %}
{% if PAGING.hasBuilt %}
<nav aria-label="Page navigation">
    <ul class="pagination justify-content-center">
    {% for key, page in PAGING.getElements %}
        {% if key == 'first' %}
        <li class="page-item">
            <a class="page-link {{ PAGING.getCurrentPage == 1 ? ' active' }}" href="{{ pagingURL }}" title="{{ LANG.t('global_paging_first', 'Trang đầu') }}">
            <i class="fa fa-angle-double-left"></i>
            </a>
        </li>
        {% elseif key =='last' %}
        <li class="page-item">
            <a class="page-link {{ PAGING.getCurrentPage == page ? ' active' }}" href="{{ pagingURL }}?page={{ page }}" title="{{ LANG.t('global_paging_last', 'Trang cuối') }}">
                <i class="fa fa-angle-double-right"></i>
            </a>
        </li>
        {% elseif page == '...' %}
        <li class="page-item disabled">
            <a class="page-link" href="#">...</a>
        </li>
        {% else %}
        <li class="page-item">
            <a class="page-link {{ PAGING.getCurrentPage == page ? ' active' }}" href="{{ pagingURL }}{{ page==1?'':'?page='~page }}" title="{{ LANG.t('global_paging_no', 'Trang') }} {{ page }}">
                {{ page }}
            </a>
        </li>
        {% endif %}
    {% endfor %}
    </ul>
</nav>
{% endif %}