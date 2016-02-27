{% if paging.total %}
    Page {{ paging.current }}/{{ paging.total }} page(s)
    {% if paging.first %}<a href="{{ BASE_URL }}{{ BASE_ADMIN }}?vs={{ REQUEST.vs }}&page={{ paging.first }}">&lt;&lt;First</a>{% endif %}
    {% if paging.previous %}&nbsp;&nbsp;<a href="{{ BASE_URL }}{{ BASE_ADMIN }}?vs={{ REQUEST.vs }}&page={{ paging.previous }}">&lt;Previous</a>{% endif %}
    {% if paging.next %}&nbsp;&nbsp;<a href="{{ BASE_URL }}{{ BASE_ADMIN }}?vs={{ REQUEST.vs }}&page={{ paging.next }}">Next&gt;</a>{% endif %}
    {% if paging.last %}&nbsp;&nbsp;<a href="{{ BASE_URL }}{{ BASE_ADMIN }}?vs={{ REQUEST.vs }}&page={{ paging.last }}">Last&gt;&gt;</a>{% endif %}
{% else %}
    {% for key,page in paging %}
        {% if page=='first' %}
            <a href="{{ BASE_URL }}{{ BASE_ADMIN }}?vs={{ REQUEST.vs }}&page=1">&lt;&lt;</a>
        {% elseif page=='last' %}
            <a href="{{ BASE_URL }}{{ BASE_ADMIN }}?vs={{ REQUEST.vs }}&page={{ key }}">&gt;&gt;</a>
        {% elseif page=='...' %}...
        {% else %}
            <a href="{{ BASE_URL }}{{ BASE_ADMIN }}?vs={{ REQUEST.vs }}&page={{ page }}">{{ page }}</a>
        {% endif %}
    {% endfor %}
{% endif %}
