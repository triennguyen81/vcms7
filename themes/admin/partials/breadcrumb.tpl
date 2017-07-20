{% for nav in BREADCRUMB %}
<li{% if loop.last %} class="active"{% endif %}>
    {% if nav.path %}
        <a href="{{ BASE_URL }}{{ nav.path }}" title="{{ nav.title }}">
            {% if nav.icon %}<i class="fa fa-{{ nav.icon }}"></i>{% endif %}
            {{ nav.title }}
        </a>
    {% else %}
        {% if nav.icon %}<i class="fa fa-{{ nav.icon }}"></i>{% endif %}
        {{ nav.title }}
    {% endif %}
</li>
{% endfor %}
