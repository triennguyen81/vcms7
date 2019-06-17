{# Extends layout.tpl for global layout structure #}
{% extends 'layout.tpl' %}
{# The following redefined block to overwrite block that defined in layout.tpl #}
{% block custom_css %}
<!--
    CSS for home page can include here.
    For global css, place them on 'partials/header.css.tpl' instead,
    or refer layout.tpl to see which file include global CSS.
-->
{% endblock custom_css %}
{% block breadcrumb %}
{% endblock breadcrumb %}
{% block body %}
<h1>Homepage body content</h1>
<p>VCMS 7.5 has been installed successfully. This is the just sample render of homepage. If you want to change theme, login to Admin Settings > Global Configuration, then find theme setting key and change value to your folder name that contain theme.
{% endblock body %}

{% block custom_js %}
<!-- Javascript include here for home page only -->
{% endblock custom_js %}
