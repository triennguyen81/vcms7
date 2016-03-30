<style type="text/css">
#sidebar-menu>li>div>a {
    padding: 12px 5px 12px 15px;
    display:block;
}
#sidebar-menu .treeview-menu>li>div>a {
    padding: 5px 5px 5px 15px;
    display: block;
}

.menu-item-placeholder {
    border: 1px dashed #ccc;
    margin-bottom:2px;
}

.menu-item-hint {
    background-color:#ccc;
    border:1px dashed #f00;
    margin-bottom: 2px;
}
.hint-disallow {
    background-color: #f00;
    border-color: #fff;
    text-align: center;
}
.hint-allow {
    background-color: #f4f4f4;
    border-color: #f00;
}
</style>
<ul class="sidebar-menu" id="sidebar-menu">
    <li class="clickable">
        
    </li>
    {% for menu in MENU %}
    {% if ADMIN.hasPermission(menu.getPath) %}
    <li id="{{ menu.getId }}" data-isparent="{{ menu.hasChild }}" class="{% if menu.hasChild %}active {%endif%}{% if not menu.getPath() %}treeview{% endif %}">
            <div data-id="{{ menu.getId }}">
                <a href="{% if not menu.getPath() %}#{% else %}{{ BASE_URL }}{{ BASE_ADMIN }}?vs={{ menu.getPath() }}{% endif %}">
                <i class="fa {{ menu.getIcon() }}"></i> <span>{{ menu.getTitle() }}</span>
                {% if menu.hasChild() %}<i class="fa fa-angle-left pull-right"></i>{% endif %}
                </a>
            </div>
            {% if menu.hasChild() %}<ul class="treeview-menu">
                {% for childmenu in menu.getChildren() %}
                {% if ADMIN.hasPermission(childmenu.getPath) %}
                <li data-ischild="1" id="{{ childmenu.getId }}">
                    <div data-id="{{ childmenu.getId }}">
                        <a href="{{ BASE_URL }}{{ BASE_ADMIN }}?vs={{ childmenu.getPath() }}">
                            <i class="fa {{ childmenu.getIcon() }}"></i> {{ childmenu.getTitle() }}
                        </a>
                    </div>
                </li>
                {% endif %}
                {% endfor %}</ul>
            {% endif %}
    </li>
    {% endif %}
    {% endfor %}
</ul>
