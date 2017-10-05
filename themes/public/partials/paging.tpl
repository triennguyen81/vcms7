{% set pagingURL = BASE_URL ~ REQUEST.get('vs') %}
{% if paramString is not empty %}
    {% set pagingURL = pagingURL ~ '&' ~ paramString|join('&') %}
{% endif %}
{% if paging %}
    <div class="paginations">
        <ul class="pager">
        {% set currentpage = REQUEST.get('page') ? REQUEST.get('page') : 1 %}
        {% if paging|length > 1 and currentpage != 1 %}
            <li class="previous">
                <a href="{{ pagingURL ~ ((currentpage - 1 > 1) ? '?page=' ~ (currentpage - 1)) }}" title="{{ LANG.t('global_paging_previous',"Trang trước") }}">&larr;</a>
            </li>
        {% endif %}
        {% for key,page in paging %}
            {% if page == '...' %}
                <li><a>...</a></li>
            {% elseif (currentpage == page) %}
                <li class="active"><a>{{ page }}</a></li>
            {% else %}
                <li>
                    <a href="{{ pagingURL ~ (page > 1 ? '?page=' ~ page) }}" title="{{ LANG.t('global_paging_no', 'Trang') }} {{ page }}">{{ page }}</a>
                </li>
            {% endif %}
        {% endfor %}
        {% if paging|length > 1 and currentpage != paging|last %}
            <li class="next">
                <a href="{{ pagingURL }}&page={{ currentpage + 1 }}" title="{{ LANG.t('global_paging_next',"Trang sau") }}">&rarr;</a>
            </li>
        {% endif %}
        </ul>
    </div>
{% endif %}