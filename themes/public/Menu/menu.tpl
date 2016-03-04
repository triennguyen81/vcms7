<ul class="lv1">
    {% set previousLeft = -10 %}
    {% set openUl = 0 %}
    {% set openLi = 0 %}
    {% for menuid in menuids %}
        {% if (menus[menuid].getLeft == previousLeft+2 ) %}</li>
            {% set openLi = openLi-1 %}
        {% endif %}
        {% if menus[menuid].getLeft == previousLeft+1 %}
        {% set openUl = openUl+1 %}
        <ul class="lv{{ openUrl+2 }}">
        {% endif %}
        <li><a href="{{ menus[menuid].getUrl }}">{{ menus[menuid].getTitle }}</a>
        {% set openLi = openLi+1 %}
        {% if (menus[menuid].getLeft > previousLeft+2) and (previousLeft > 0) %}
            {% set jumpLevel = ((menus[menuid].getLeft - previousLeft)/2+1) %}
            {% for i in 0..jumpLevel %}
        </li></ul>
                {% set openUl=openUl-1 %}
                {% set openLi=openLi-1 %}
            {% endfor %}
        {% endif %}
        {% set previousLeft = menus[menuid].getLeft %}
    {% endfor %}
    {% for j in 1..openUl %}
    </li></ul>
        {% set openLi=openLi-1 %}
    {% endfor %}
    {% for k in 1..openLi %}</li>{% endfor %}
</ul><!-- .lv1 -->
