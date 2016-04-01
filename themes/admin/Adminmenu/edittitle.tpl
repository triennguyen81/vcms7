<ul class="sidebar-menu" id="sidebar-menu">
    {% include 'Adminmenu/method.tpl' %}
    {% for menu in MENU %}
    {% if ADMIN.hasPermission(menu.getPath) %}
    <li class="{% if menu.hasChild %}active {%endif%}{% if not menu.getPath() %}treeview{% endif %}">
        <a href="#">
            <i class="fa {{ menu.getIcon() }}"></i>
            <span id="admin_menus_title" data-value="{{ menu.getTitle }}" data-url="{{ BASE_URL }}{{ BASE_ADMIN }}?vs=adminmenu/edittitle" data-type="text" data-pk="{{ menu.getId }}" class="editableText">{{ menu.getTitle() }}</span>
            {% if menu.hasChild() %}<i class="fa fa-angle-left pull-right"></i>{% endif %}
        </a>
        {% if menu.hasChild() %}<ul class="treeview-menu">
            {% for childmenu in menu.getChildren() %}
            {% if ADMIN.hasPermission(childmenu.getPath) %}
            <li>
                <a href="#">
                    <i class="fa {{ childmenu.getIcon() }}"></i>
                    <span id="admin_menus_title" data-value="{{ childmenu.getTitle }}" data-url="{{ BASE_URL }}{{ BASE_ADMIN }}?vs=adminmenu/edittitle" data-type="text" data-pk="{{ childmenu.getId }}" class="editableText">{{ childmenu.getTitle() }}</span>
                </a>
            </li>
            {% endif %}
            {% endfor %}</ul>
        {% endif %}
    </li>
    {% endif %}
    {% endfor %}
</ul>
