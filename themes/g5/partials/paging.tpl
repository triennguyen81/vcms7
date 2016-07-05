{% set pagingURL = BASE_URL~REQUEST.get('vs') %}
{% if paging %}
<div class="paging pull-right">
    <ul>
    {% set currentpage = REQUEST.get('page') %}
    {% for key,page in paging %}
        {% if page=='...' %}
            <li class="disabled"><a href="javascript:;">...</a></li>
        {% else %}
            <li{{ currentpage == page ? ' class="active"' }}>
                <a title="{{ LANG.t('global_paging_no',"Trang") }} {{ page }}" href="{{ pagingURL }}?page={{ page }}">{{ page }}</a>
            </li>
        {% endif %}
    {% endfor %}
    </ul>
</div>
{% endif %}