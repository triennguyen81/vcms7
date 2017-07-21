<!DOCTYPE html>
<!--[if lt IE 7]> <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]> <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]> <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!-->
<html xmlns:og="http://opengraphprotocol.org/schema/" xmlns:fb="http://www.facebook.com/2008/fbml" class="no-js">
    <!--<![endif]-->
    <head>
        <title>{{ TITLETAG }}</title>
        <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
        <meta name="viewport" content="width=device-width, initial-scale=1"/>
        <meta name="author" content="{% setting global_meta_author = 'Viet Solution' %}">
        {% if SETTING.s('global_google_site_verification')is not empty %}
        <meta name="google-site-verification" content="{{ SETTING.s('global_google_site_verification') }}"/>
        {% endif %}
        <meta http-equiv="Content-Language" content="{{ LANG.getLanguage.getCode }}"/>
        <meta name="title" content="{{ TITLE }}">
        {% if META_DESCRIPTION is not empty %}
        <meta name="description" content="{{ META_DESCRIPTION }}">
        {% endif %}
        {% if META_KEYWORD is not empty %}
        <meta name="keyword" content="{{ META_KEYWORD }}">
        {% endif %}
        <base href="{{ ROOT_URL }}">
        <link href="{{ CANONICAL }}" rel="canonical">
        {% block custom_css %}{% endblock %}
        {% include 'partials/header.css.tpl' %}
    </head>
    <body>
        {% include 'partials/header.tpl' %}
        {% block body %}{% endblock %}
        {% include 'partials/footer.tpl' %}
        {% include 'partials/footer.js.tpl' %}
        {% block custom_js %}{% endblock %}
    </body>
</html>
