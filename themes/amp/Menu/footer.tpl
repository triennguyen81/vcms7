<ul>
    {% for item in menuItems %}
    <li><a href="{{ BASE_URL }}{{ item.getPath }}" title="{{ item.getTitle }}">{{ item.getTitle }}</a></li>
    {% endfor %}
</ul>
