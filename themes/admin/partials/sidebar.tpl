<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
        <!-- sidebar menu: : style can be found in sidebar.less -->
        <ul class="sidebar-menu" id="sidebar-menu">
            {% for menu in MENU %}
            {% if ADMIN.hasPermission(menu.getPath) %}
            <li class="{% if not menu.getPath() %}treeview{% endif %}{%if menu.isActive() %}active{% endif %}">
                <a href="{% if not menu.getPath() %}#{% else %}{{ BASE_URL }}{{ BASE_ADMIN }}?vs={{ menu.getPath() }}{% endif %}">
                    <i class="fa {{ menu.getIcon() }}"></i> <span>{{ menu.getTitle() }}</span>
                    {% if menu.hasChild() %}<i class="fa fa-angle-left pull-right"></i>{% endif %}
                </a>
                {% if menu.hasChild() %}<ul class="treeview-menu">
                {% for childmenu in menu.getChildren() %}
                {% if ADMIN.hasPermission(childmenu.getPath) %}
                <li{% if childmenu.isActive() %} class="active"{% endif %}><a href="{{ BASE_URL }}{{ BASE_ADMIN }}?vs={{ childmenu.getPath() }}"><i class="fa {{ childmenu.getIcon() }}"></i> {{ childmenu.getTitle() }}</a></li>
                {% endif %}
                {% endfor %}</ul>
                {% endif %}
            </li>
            {% endif %}
            {% endfor %}
        </ul>
    </section>
    <!-- /.sidebar -->
</aside>
