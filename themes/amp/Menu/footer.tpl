<ul>
    {% for item in menuItems %}
    <li><a href="{{ item.getPath }}" title="{{ item.getTitle }}">{{ item.getTitle }}</a></li>
    {% endfor %}
</ul>
