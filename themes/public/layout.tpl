<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!-->
<html xmlns:og="http://opengraphprotocol.org/schema/" xmlns:fb="http://www.facebook.com/2008/fbml" class="no-js">
<!--<![endif]-->
    <head>
        <title>{{ TITLETAG }}</title>
        <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
        <meta name="viewport" content="width=device-width, initial-scale=1"/>
        <meta name="author" content="{% setting global_meta_author = 'Viet Solution' %}">
        {% if SETTING.s('global_google_site_verification') is not empty %}
            <meta name="google-site-verification" content="{{ SETTING.s('global_google_site_verification') }}"/>
        {% endif %}
        <meta http-equiv="Content-Language" content="{{ LANG.getLanguage.getCode }}" />
        <meta name="title" content="{{ TITLE }}">
        <meta name="description" content="{{ META_DESCRIPTION }}">
        <meta name="keyword" content="{{ META_KEYWORD }}">
        <base href="{{ BASE_URL }}" >
        <link href="{{ CANONICAL }}" rel="canonical">

        {% include 'partials/header_css.tpl' %}
        {% block custom_css %}{% endblock %}
    </head>
    <body>
        {% include 'partials/header.tpl' %}

        {% include 'partials/breadcrumb.tpl' %}

        {% block body %}{% endblock %}

        {% include 'partials/footer.tpl' %}
        {% include 'partials/footer_js.tpl' %}

        {% block custom_js %}{% endblock %}
        
        {% include 'partials/notification.tpl' %}
        {% include 'partials/ga.tpl' %}
    </body>
</html>