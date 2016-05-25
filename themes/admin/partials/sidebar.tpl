<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
        <!-- sidebar menu: : style can be found in sidebar.less -->
        {# using include to save if statement #}
        {% if ADMIN.mode == 'adminmenu' %}
            {% if SESSION.get('adminmenu_method') == 'drag' %}
                {% include 'Adminmenu/dragable.tpl' %}
            {% elseif SESSION.get('adminmenu_method') == 'name' %}
                {% include 'Adminmenu/edittitle.tpl' %}
            {% else %}
                {% include 'Adminmenu/editpath.tpl' %}
            {% endif %}
        {% else %}
            {% include 'Adminmenu/nondragable.tpl' %}
        {% endif %}
    </section>
    <!-- /.sidebar -->
</aside>
