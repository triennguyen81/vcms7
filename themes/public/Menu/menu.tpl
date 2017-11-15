<nav id="max-menu-page" class="hidden-xs hidden-sm">
<ul class="lv1">
    {% set url = PATH.getAlias(REQUEST.vs()) %}
    {% set previousLevel = 1 %} {# khởi tạo level để so sánh #}
    {% set openUl = 0 %} {# biến để track có bao nhiêu ul được mở #}
    {% set openLi = 0 %} {# biến để track có bao nhiêu li được mở #}
    {% for item in menuItems %}
        {% if item.getLevel == 0 %}
            {% set itemLv0 = item %}
        {% endif %}
        {# menu hiện tại ngang cấp với menu trước, đóng li #}
        {% if item.getLevel == previousLevel and openLi > 0 %}</li>
            {% set openLi = openLi-1 %}
        {% endif %}
        {# menu hiện tại không ngang cấp, không phải menu con => nhảy cấp #}
        {% if (item.getLevel < previousLevel) %}
            {% set jumpLevel = previousLevel-item.getLevel %} {# tính toán số cấp nhảy #}
            {% for i in 1..jumpLevel %}
        </li></ul></li>
                {% set openUl=openUl-1 %}
                {% set openLi=openLi-2 %}
            {% endfor %}
        {% endif %}
        {# menu hiện tại là menu con của menu trước, mở thêm ul #}
        {% if item.getLevel == previousLevel+1 %}
        {% set openUl = openUl+1 %}
        <ul>
        {% endif %}
        <li{{ item.getModuleSlug == REQUEST.vs(0) ? ' class="active"' }}>
            <a href="{{ BASE_URL ~ item.getPath }}" title="{{ item.getTitle }}"{{ item.getTarget ? ' target="' ~ item.getTarget ~ '"' }}>
                {{ item.getTitle }}
            </a>
        {% set openLi = openLi+1 %}
        {% set previousLevel = item.getLevel %}
    {% endfor %}
    {% if openUl > 0 %}
        {% for j in 1..openUl %}
        </li></ul>
        {% set openLi=openLi-1 %}
        {% endfor %}
    {% endif %}
    {% if openLi %}{% for k in 1..openLi %}</li>{% endfor %}{% endif %}
</ul><!-- .slimmenu -->
</nav>

<div class="m-extend-overlay close-m-extend"></div>
<nav id="nav-menu-page" class="open-m-extend visible-xs visible-sm" data-fix-extend="#min-menu-page">
    <span style="color: #333">Menu</span>
    <button class="btn btn-info btn-md"><i class="fa fa-navicon"></i></button>
    
</nav><!-- #nav menu page -->
<nav id="min-menu-page" class="m-extend m-extend-fix-left"> 
    <div class="title">Menu</div>
    <ul class="lv1">
        {% set url = PATH.getAlias(REQUEST.vs()) %}
        {% set previousLevel = 0 %} {# khởi tạo level để so sánh #}
        {% set openUl = 0 %} {# biến để track có bao nhiêu ul được mở #}
        {% set openLi = 0 %} {# biến để track có bao nhiêu li được mở #}
        {% for item in menuitems %}
            {% if item.getLevel == 0 %}
                {% set itemLv0 = item %}
            {% endif %}
            {# menu hiện tại ngang cấp với menu trước, đóng li #}
            {% if item.getLevel == previousLevel and openLi > 0 %}</li>
                {% set openLi = openLi-1 %}
            {% endif %}
            {# menu hiện tại không ngang cấp, không phải menu con => nhảy cấp #}
            {% if (item.getLevel < previousLevel) %}
                {% set jumpLevel = previousLevel-item.getLevel %} {# tính toán số cấp nhảy #}
                {% for i in 1..jumpLevel %}
            </li></ul></li>
                    {% set openUl=openUl-1 %}
                    {% set openLi=openLi-2 %}
                {% endfor %}
            {% endif %}
            {# menu hiện tại là menu con của menu trước, mở thêm ul #}
            {% if item.getLevel == previousLevel+1 %}
            {% set openUl = openUl+1 %}
            <ul>
            {% endif %}
            <li{{ item.getModuleSlug == REQUEST.vs(0) ? ' class="active"' }}>
                <a href="{{ BASE_URL ~ item.getPath }}" title="{{ item.getTitle }}"{{ item.getTarget ? ' target="' ~ item.getTarget ~ '"' }}>
                    {{ item.getTitle }}
                </a>
            {% set openLi = openLi+1 %}
            {% set previousLevel = item.getLevel %}
        {% endfor %}
        {% if openUl > 0 %}
            {% for j in 1..openUl %}
            </li></ul>
            {% set openLi=openLi-1 %}
            {% endfor %}
        {% endif %}
        {% if openLi %}{% for k in 1..openLi %}</li>{% endfor %}{% endif %}
    </ul><!-- .slimmenu -->              
    <div class="exit close-m-extend" data-fix-extend="#min-menu-page">
        <i class="fa fa-times-circle" aria-hidden="true"></i>
    </div>
</nav><!-- #min-menu-page -->