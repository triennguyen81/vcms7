<ul class="lv1">
    {% set previousLeft = -10 %} {# khởi tạo left để so sánh #}
    {% set openUl = 0 %} {# biến để track có bao nhiêu ul được mở #}
    {% set openLi = 0 %} {# biến để track có bao nhiêu li được mở #}
    {% for menuid in menuids %}
        {# menu hiện tại ngang cấp với menu trước, đóng li #}
        {% if (menus[menuid].getLeft == previousLeft+2 ) %}</li>
            {% set openLi = openLi-1 %}
        {% endif %}
        {# menu hiện tại không ngang cấp, không phải menu con => nhảy cấp #}
        {% if (menus[menuid].getLeft > previousLeft+2) and (previousLeft > 0) %}
            {% set jumpLevel = ((menus[menuid].getRight - previousLeft)/2-1) %} {# tính toán số cấp nhảy #}
            {% for i in 1..jumpLevel %}
        </li></ul></li>
                {% set openUl=openUl-1 %}
                {% set openLi=openLi-2 %}
            {% endfor %}
        {% endif %}
        {# menu hiện tại là menu con của menu trước, mở thêm ul #}
        {% if menus[menuid].getLeft == previousLeft+1 %}
        {% set openUl = openUl+1 %}
        <ul class="lv{{ openUrl+2 }}">
        {% endif %}
        <li><a href="{{ BASE_URL }}{{ menus[menuid].getPath }}">{{ menus[menuid].getTitle }}</a>
        {% set openLi = openLi+1 %}
        {% set previousLeft = menus[menuid].getLeft %}
    {% endfor %}
    {% if openUl > 0 %}
        {% for j in 1..openUl %}
        </li></ul>
        {% set openLi=openLi-1 %}
        {% endfor %}
    {% endif %}
    {% if openLi %}{% for k in 1..openLi %}</li>{% endfor %}{% endif %}
</ul><!-- .lv1 -->
