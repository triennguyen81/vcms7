{% set pagingURL = BASE_URL ~ REQUEST.get('vs') %}
{% if paging %}
<nav class="pull-right">
    <ul class="pagination">
        {% set currentpage = REQUEST.get('page') %}
        {% for key,page in paging %}
            {% if key == 'first' %}
                <li{{ currentpage == 1 ? ' class="active"' }}>
                    <a href="{{ pagingURL }}?page=1" title="{{ LANG.t('global_paging_first', 'Trang đầu') }}">
                        <i class="fa fa-angle-left" aria-hidden="true"></i>
                    </a>
                </li>
            {% elseif key =='last' %}
                <li{{ currentpage == page ? ' class="active"' }}>
                    <a href="{{ pagingURL }}?page={{ page }}" title="{{ LANG.t('global_paging_last', 'Trang cuối') }}">
                        <i class="fa fa-angle-right" aria-hidden="true">
                    </a>
                </li>
            {% elseif page == '...' %}
                <li><a href="#">...</a></li>
            {% else %}
                <li{{ currentpage == page ? ' class="active"' }}>
                    <a href="{{ pagingURL }}?page={{ page }}" title="{{ LANG.t('global_paging_no', 'Trang') }} {{ page }}">
                        {{ page }}
                    </a>
                </li>
            {% endif %}
        {% endfor %}
    </ul>
</nav>
<div class="clearfix"></div>
{% endif %}