{% if paging.total %}
    {{ LANG.t('global_paging_no',"Trang") }} {{ paging.current }}/{{ paging.total }} {{ LANG.t('global_paging_total',"Tổng số trang") }}
    <ul class="pagination pull-right" style="margin: 2px 0px;">
        {% if paging.first %}<li class="paginate_button"><a href="{{ BASE_URL }}{{ BASE_ADMIN }}?vs={{ REQUEST.vs }}&page={{ paging.first }}">{{ LANG.t('global_paging_first',"Trang đầu") }}</a></li>{% endif %}
        {% if paging.previous %}<li class="paginate_button"><a href="{{ BASE_URL }}{{ BASE_ADMIN }}?vs={{ REQUEST.vs }}&page={{ paging.previous }}">{{ LANG.t('global_paging_previous',"Trang trước") }}</a></li>{% endif %}
        {% if paging.next %}<li class="paginate_button"><a href="{{ BASE_URL }}{{ BASE_ADMIN }}?vs={{ REQUEST.vs }}&page={{ paging.next }}">{{ LANG.t('global_paging_next',"Trang sau") }}</a></li>{% endif %}
        {% if paging.last %}<li class="paginate_button"><a href="{{ BASE_URL }}{{ BASE_ADMIN }}?vs={{ REQUEST.vs }}&page={{ paging.last }}">{{ LANG.t('global_paging_last',"Trang cuối") }}</a></li>{% endif %}
    </ul>
{% else %}
    {% if paging %}<ul class="pagination pull-right" style="margin: 2px 0px;">
        {% set currentpage = REQUEST.get('page') %}
        {% for key,page in paging %}
            {% if key=='first' %}
                <li class="paginate_button{% if currentpage== 1%} active{% endif %}"><a title="{{ LANG.t('global_paging_first',"Trang đầu") }}" href="{{ BASE_URL }}{{ BASE_ADMIN }}?vs={{ REQUEST.vs }}&page=1">&lt;&lt;</a></li>
            {% elseif key=='last' %}
                <li class="paginate_button{% if currentpage==page %} active{% endif %}"><a title="{{ LANG.t('global_paging_last',"Trang cuối") }}" href="{{ BASE_URL }}{{ BASE_ADMIN }}?vs={{ REQUEST.vs }}&page={{ page }}">&gt;&gt;</a></li>
            {% elseif page=='...' %}<li class="paginate_button disabled"><a href="#">...</a></li>
            {% else %}
                <li class="paginate_button{% if currentpage==page %} active{% endif %}"><a title="{{ LANG.t('global_paging_no',"Trang") }} {{ page }}" href="{{ BASE_URL }}{{ BASE_ADMIN }}?vs={{ REQUEST.vs }}&page={{ page }}">{{ page }}</a></li>
            {% endif %}
            </li>
        {% endfor %}
    </ul>{% endif %}
{% endif %}
