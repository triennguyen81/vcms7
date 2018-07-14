<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!-->
<html lang="{{ LANG.getLanguage.getCode }}">
<!--<![endif]-->
    <head>
        <title>{{ TITLETAG }}</title>
        <base href="{{ BASE_URL }}">
        {% include 'partials/link.rel.tpl' %}
        {% include 'partials/meta.tpl' %}
        {% include 'partials/google.structured.tpl' %}
        {% include 'partials/header.css.tpl' %}
        {% block custom_css %}{% endblock %}
    </head>
    <body>
        {% include 'partials/header.tpl' %}
        {% block body %}{% endblock %}
        {% include 'partials/footer.tpl' %}
        {% include 'partials/footer.js.tpl' %}
        {% block custom_js %}{% endblock %}
        {% include 'partials/google.analytics.tpl' %}
    </body>
</html>
