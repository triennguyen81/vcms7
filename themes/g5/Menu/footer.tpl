<ul>
{% for item in menuitems %}
    <li>
        <a href="{{ BASE_URL ~ item.getPath }}" title="{{ item.getTitle }}">
            {{ item.getTitle }}
        </a>
    </li>
{% endfor %}
</ul>