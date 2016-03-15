<ul class="menu-items" id="menu-items">
    {% set previousLevel = 0 %} {# khởi tạo level để so sánh #}
    {% set openUl = 0 %} {# biến để track có bao nhiêu ul được mở #}
    {% set openLi = 0 %} {# biến để track có bao nhiêu li được mở #}
    {% for item in menuitems %}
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
        <li class="menu-item" id="{{ item.getId }}"><div>
            <div id="menu-content-{{ item.getId }}" data-id="{{ item.getId }}" class="menu-content">
                {{ item.getTitle }}
                <div class="btn-group btn-group-xs pull-right">
                    <a disabled class="btn-default btn">{{ item.getObjectType }}</a>
                    <a class="btn btn-info" data-toggle="dropdown" href="#">
                        <i class="clickable fa fa-external-link"></i>
                    </a>
                    <a data-id="{{ item.getId }}" class="btn-edit btn btn-info"><i class="clickable fa fa-edit"></i></a>
                    <a data-objact="delete" data-objname="{{ item.getTitle }}" data-objid="{{ item.getId }}" data-toggle="modal" data-target="#modal-confirm" class="btn btn-danger"><i class="clickable fa fa-remove"></i></a>
                    <ul class="dropdown-menu">
                      <li role="presentation"><a id="a{{ item.getId }}-1" data-id="{{ item.getId }}" data-type="_blank" class="target clickable" role="menuitem" tabindex="-1" href="#"><i class="fa fa-check i{{ item.getId }}{% if item.getTarget is same as("_blank") %} text-green{% else %} text-white{% endif %}" id="ia{{ item.getId }}-1"></i>_blank</a></li>
                      <li role="presentation"><a id="a{{ item.getId }}-2" data-id="{{ item.getId }}" data-type="_self" class="target clickable" role="menuitem" tabindex="-1" href="#"><i class="fa fa-check i{{ item.getId }}{% if item.getTarget is same as("_self") %} text-green{% else %} text-white{% endif %}" id="ia{{ item.getId }}-2"></i>_self</a></li>
                      <li role="presentation"><a id="a{{ item.getId }}-3" data-id="{{ item.getId }}" data-type="_parent" class="target clickable" role="menuitem" tabindex="-1" href="#"><i class="fa fa-check i{{ item.getId }}{% if item.getTarget is same as("_parent") %} text-green{% else %} text-white{% endif %}" id="ia{{ item.getId }}-3"></i>_parent</a></li>
                      <li role="presentation"><a id="a{{ item.getId }}-4" data-id="{{ item.getId }}" data-type="_top" class="target clickable" role="menuitem" tabindex="-1" href="#"><i class="fa fa-check i{{ item.getId }}{% if item.getTarget is same as("_top") %} text-green{% else %} text-white{% endif %}" id="ia{{ item.getId }}-4"></i>_top</a></li>
                    </ul>
                </div>
            </div>
        </div>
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
</ul><!-- .lv1 -->
