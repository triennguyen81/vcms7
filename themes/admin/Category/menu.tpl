<ul class="menu-items" id="menu-items">
    {% set previousLevel = 0 %} {# khởi tạo level để so sánh #}
    {% set openUl = 0 %} {# biến để track có bao nhiêu ul được mở #}
    {% set openLi = 0 %} {# biến để track có bao nhiêu li được mở #}
    {% for item in list %}
        {% if not item.isRoot %}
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
                    {% if ADMIN.hasPermission('category/edit') %}
                        <a class="btn-edit btn btn-info clickable">{{ LANG.t('categories_edit_fast',"Sửa Tiêu đề") }}</a>
                        <a data-id="{{ item.getId }}" class="btn-edit btn btn-info" href="{{ MODULE_URL }}edit/{{ item.getId }}"><i class="clickable fa fa-edit"></i></a>
                    {% endif %}
                    {% if ADMIN.hasPermission('category/delete') %}
                    {% if item.isLeaf %}
                        <a data-objact="delete" data-objname="{{ item.getTitle }}" data-objid="{{ item.getId }}" data-toggle="modal" data-target="#modal-confirm" class="btn btn-danger"><i class="clickable fa fa-remove"></i></a>
                    {% endif %}
                    {% endif %}
                </div>
            </div>
        </div>
        {% set openLi = openLi+1 %}
        {% set previousLevel = item.getLevel %}
        {% endif %}
    {% endfor %}

    {% if openUl > 0 %}
        {% for j in 1..openUl %}
        </li></ul>
        {% set openLi=openLi-1 %}
        {% endfor %}
    {% endif %}
    {% if openLi %}{% for k in 1..openLi %}</li>{% endfor %}{% endif %}
</ul><!-- .lv1 -->