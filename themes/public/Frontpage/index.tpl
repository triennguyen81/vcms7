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
{% include 'Frontpage/index.html' %}
{% endblock body %}

{% block custom_js %}
<!-- Javascript include here for home page only -->
{% endblock custom_js %}
