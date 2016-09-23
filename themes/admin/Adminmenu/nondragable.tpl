<ul class="sidebar-menu" id="sidebar-menu">
{% for menu in MENU %}
    {% if ADMIN.hasPermission(menu.getPath) %}
        <li class="{{ menu.hasChild() ? 'treeview ' }}{{ menu.isActive() ? 'active' }}">
            <a href="{{ menu.hasChild() ? '#' : BASE_URL ~ BASE_ADMIN ~ '?vs=' ~ menu.getPath() }}">
                <i class="fa {{ menu.getIcon() }}"></i> <span>{{ menu.getTitle() }}</span>
                {% if menu.getPath() == 'contact' %}
                    <span class="label label-success">{{ totalContactNew }}</span>
                {% endif %}
                {% if menu.hasChild() %}
                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                {% endif %}
            </a>
            {% if menu.hasChild() %}
                <ul class="treeview-menu">
                {% for childmenu in menu.getChildren() %}
                    {% if ADMIN.hasPermission(childmenu.getPath) %}
                        <li{{ childmenu.isActive() ? ' class="active"' }}>
                            <a href="{{ BASE_URL ~ BASE_ADMIN }}?vs={{ childmenu.getPath() }}">
                                <i class="fa {{ childmenu.getIcon() }}"></i> {{ childmenu.getTitle() }}
                            </a>
                        </li>
                    {% endif %}
                {% endfor %}
                </ul>
            {% endif %}
        </li>
    {% endif %}
{% endfor %}
</ul>
