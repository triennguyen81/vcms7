<style type="text/css">
.sidebar-menu .child-menu>li>a {
    padding: 5px 5px 5px 15px;
    display: block;
    font-size: 14px;
}
</style>
<ul class="sidebar-menu" id="sidebar-menu">
    {% include 'Adminmenu/method.tpl' %}
    {% for menu in MENU %}
    {% if ADMIN.hasPermission(menu.getPath) %}
    <li class="{% if menu.hasChild %}active {%endif%}{% if not menu.getPath() %}treeview{% endif %}">
        <a href="#">
            <i class="fa {{ menu.getIcon() }}"></i>
            <span data-name="title" data-value="{{ menu.getTitle }}" data-url="{{ BASE_URL }}{{ BASE_ADMIN }}?vs=adminmenu/edittitle" data-type="text" data-pk="{{ menu.getId }}" class="editable-text">{{ menu.getTitle() }}</span>
            {% if menu.hasChild() %}<i class="fa fa-angle-left pull-right"></i>{% endif %}
        </a>
        {% if menu.hasChild() %}<ul class="child-menu">
            {% for childmenu in menu.getChildren() %}
            {% if ADMIN.hasPermission(childmenu.getPath) %}
            <li>
                <a href="#">
                    <i class="fa {{ childmenu.getIcon() }}"></i>
                    <span data-name="title" data-value="{{ childmenu.getTitle }}" data-url="{{ BASE_URL }}{{ BASE_ADMIN }}?vs=adminmenu/edittitle" data-type="text" data-pk="{{ childmenu.getId }}" class="editable-text">{{ childmenu.getTitle() }}</span>
                </a>
            </li>
            {% endif %}
            {% endfor %}</ul>
        {% endif %}
    </li>
    {% endif %}
    {% endfor %}
</ul>
