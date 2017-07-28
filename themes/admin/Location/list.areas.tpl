<ul class="area-items">
    {% for item in areas %}
    <li class="area-item" id="area-item-{{ item.getId }}">
        <div id="area-content-{{ item.getId }}" data-id="{{ item.getId }}" class="area-content">
        {% include 'Location/list.area.tpl' %}
        </div>
        <div class="clearfix"></div>
    </li>
    {% endfor %}
</ul>
