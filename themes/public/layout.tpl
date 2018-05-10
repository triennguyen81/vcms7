<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!-->
<html xmlns:og="http://opengraphprotocol.org/schema/" xmlns:fb="http://www.facebook.com/2008/fbml" class="no-js">
<!--<![endif]-->
    <head>
        {% if SETTING.s('global_google_analytics_code') is not empty %}
            <!-- Global site tag (gtag.js) - Google Analytics -->
            <script async src="https://www.googletagmanager.com/gtag/js?id={{ SETTING.s('global_google_analytics_code') }}"></script>
            <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());

            gtag('config', '{{ SETTING.s("global_google_analytics_code") }}');
            </script>
        {% endif %}
        <title>{{ TITLETAG }}</title>
        <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
        <meta name="viewport" content="width=device-width, initial-scale=1"/>
        <meta name="author" content="{% setting global_meta_author = 'Viet Solution' %}">
        {% if SETTING.s('global_google_site_verification') is not empty %}
            <meta name="google-site-verification" content="{{ SETTING.s('global_google_site_verification') }}"/>
        {% endif %}
        <meta http-equiv="Content-Language" content="{{ LANG.getLanguage.getCode }}" />
        {% if TITLE is not empty %}
            <meta name="title" content="{{ TITLE }}">
        {% endif %}
        {% if META_DESCRIPTION is not empty %}
            <meta name="description" content="{{ META_DESCRIPTION }}">
        {% endif %}
        {% if META_KEYWORD is not empty %}
            <meta name="keyword" content="{{ META_KEYWORD }}">
        {% endif %}
        {% if SETTING.s('global_meta_robots_noindex', 0) %}
            <meta name="robots" content="noindex">
        {% endif %}
        <base href="{{ ROOT_URL }}" >
        {% include 'partials/fb.opengraph.tpl' %}
        {% include 'partials/twitter.card.tpl' %}
        {% include 'partials/link.rel.tpl' %}
        {% if SETTING.s('global_favicon_url') is not empty %}
            <link rel="shortcut icon" href="{{ SETTING.s('global_favicon_url') }}" type="{{ SETTING.s('global_favicon_type', 'image/x-icon') }}">
        {% endif %}

        {% include 'partials/header.css.tpl' %}
        {% block custom_css %}{% endblock %}
    </head>
    <body>
        {% block header %}
            {% include 'partials/header.tpl' %}
        {% endblock header %}

        {% block breadcrumb %}
            {% include 'partials/breadcrumb.tpl' %}
        {% endblock breadcrumb %}

        {% block body %}{% endblock %}

        {% block footer %}
            {% include 'partials/footer.tpl' %}
            {% include 'partials/footer.js.tpl' %}
        {% endblock footer %}

        {% block custom_js %}{% endblock %}
    </body>
</html>
