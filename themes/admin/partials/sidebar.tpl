<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
        <!-- sidebar menu: : style can be found in sidebar.less -->
        {# using include to save if statement #}
        {% if ADMIN.mode == 'adminmenu' %}
            {% include 'Adminmenu/dragable.tpl' %}
        {% else %}
            {% include 'Adminmenu/nondragable.tpl' %}
        {% endif %}
    </section>
    <!-- /.sidebar -->
</aside>
