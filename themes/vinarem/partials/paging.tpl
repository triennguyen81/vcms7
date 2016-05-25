{% set pagingURL = BASE_URL~REQUEST.get('vs') %}
{% if paging %}<ul class="pagination pull-right" style="margin: 2px 0px;">

    {% set currentpage = REQUEST.get('page') %}

    {% for key,page in paging %}

        {% if key=='first' %}

            <li class="paginate_button{% if currentpage== 1%} active{% endif %}"><a title="{{ LANG.t('global_paging_first',"Trang đầu") }}" href="{{ pagingURL }}?page=1">&lt;&lt;</a></li>

        {% elseif key=='last' %}

            <li class="paginate_button{% if currentpage==page %} active{% endif %}"><a title="{{ LANG.t('global_paging_last',"Trang cuối") }}" href="{{ pagingURL }}?page={{ page }}">&gt;&gt;</a></li>

        {% elseif page=='...' %}<li class="paginate_button disabled"><a href="#">...</a></li>

        {% else %}

            <li class="paginate_button{% if currentpage==page %} active{% endif %}"><a title="{{ LANG.t('global_paging_no',"Trang") }} {{ page }}" href="{{ pagingURL }}?page={{ page }}">{{ page }}</a></li>

        {% endif %}

        </li>

    {% endfor %}

</ul>{% endif %}