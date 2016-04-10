{% for dep in listSupportOnline %}
    {{ dep.getTitle }}
    {% if dep.hasItem %}
        {% for item in dep.getItems %}
        {{ item.getName }}
        {% endfor %}
    {% endif %}
{% endfor %}
