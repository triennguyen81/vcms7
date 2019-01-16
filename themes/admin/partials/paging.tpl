{% if pagingURL is empty %}{% set pagingURL = BASE_URL~REQUEST.vs %}{% endif %}
{% if PAGING.getParameterString is not empty %}{% set pagingURL = pagingURL~"&"~PAGING.getParameterString|join('&') %}{% endif %}
{% set pagingElements = PAGING.getElements %}
{% if pagingElements.total %}
    {{ LANG.t('global_paging_no',"Trang") }} {{ paging.current }}/{{ paging.total }} {{ LANG.t('global_paging_total',"Tổng số trang") }}
    <ul class="pagination pull-right" style="margin: 2px 0px;">
        {% if paging.first %}<li class="paginate_button"><a href="{{ pagingURL }}&page={{ paging.first }}">{{ LANG.t('global_paging_first',"Trang đầu") }}</a></li>{% endif %}
        {% if paging.previous %}<li class="paginate_button"><a href="{{ pagingURL }}&page={{ paging.previous }}">{{ LANG.t('global_paging_previous',"Trang trước") }}</a></li>{% endif %}
        {% if paging.next %}<li class="paginate_button"><a href="{{ pagingURL }}&page={{ paging.next }}">{{ LANG.t('global_paging_next',"Trang sau") }}</a></li>{% endif %}
        {% if paging.last %}<li class="paginate_button"><a href="{{ pagingURL }}&page={{ paging.last }}">{{ LANG.t('global_paging_last',"Trang cuối") }}</a></li>{% endif %}
    </ul>
{% else %}
    {% if pagingElements %}
        <ul class="pagination pull-right" style="margin: 2px 0px;">
            {% set currentpage = REQUEST.get('page') %}
            {% for key,page in pagingElements %}
                {% if key=='first' %}
                    <li class="paginate_button{% if currentpage== 1%} active{% endif %}"><a title="{{ LANG.t('global_paging_first',"Trang đầu") }}" href="{{ pagingURL }}">&lt;&lt;</a></li>
                {% elseif key=='last' %}
                    <li class="paginate_button{% if currentpage==page %} active{% endif %}"><a title="{{ LANG.t('global_paging_last',"Trang cuối") }}" href="{{ pagingURL }}&page={{ page }}">&gt;&gt;</a></li>
                {% elseif page=='...' %}<li class="paginate_button disabled"><a href="#">...</a></li>
                {% else %}
                    <li class="paginate_button{% if currentpage==page %} active{% endif %}"><a title="{{ LANG.t('global_paging_no',"Trang") }} {{ page }}" href="{{ pagingURL ~ (page == 1 ? '' : '&page=' ~ page) }}">{{ page }}</a></li>
                {% endif %}
                </li>
            {% endfor %}
        </ul>
    {% endif %}
{% endif %}
