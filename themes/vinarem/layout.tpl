<<<<<<< HEAD
<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!-->
<html xmlns:og="http://opengraphprotocol.org/schema/" xmlns:fb="http://www.facebook.com/2008/fbml" class="no-js" lang="{{ AppgetLocale }}">
<!--<![endif]-->
    <head>
        <title>{{ TITLETAG }}</title>
        <link href="{{ RequestgetUri }}" rel="canonical">
        <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
        <meta name="viewport" content="width=device-width, initial-scale=1"/>
        <meta name="author" content="Viet Solution">
        <meta name="google-site-verification" content="{{ GOOGLE_SITE_VERIFICATION }}" bd-if="GOOGLE_SITE_VERIFICATION"/>
        <meta name="SKYPE_TOOLBAR" content="SKYPE_TOOLBAR_PARSER_COMPATIBLE" />
        <meta http-equiv="Content-Language" content="vi" />
        <meta name="title" content="{{ TITLE }}">
        <meta name="description" content="{{ META_DESCRIPTION }}">
        <meta name="keyword" content="{{ META_KEYWORD }}">
        <base href="{{ BASE_URL }}" >
        <link rel="alternate" href="{{ BASE_URL }}" hreflang="vn-vi" />
        <!-- Place favicon.ico and apple-touch-icon.png in the root directory -->
        {% block custom_css %}{% endblock %}
        {% include 'partials/header_css.tpl' %}
        {# include 'partials/header_js.tpl' #}
        {# include 'partials/js.tpl' #}
    </head>
    <body dir='{{ LocalizationgetCurrentLocaleDirection }}' onload="initialize()">
        {% include 'partials/header.tpl' %}
        {% block breadcrumb %}
        {% include 'partials/breadcrumb.tpl' %}
        {% endblock %}

        {% block body %}{% endblock %}

        {% include 'partials/footer.tpl' %}
        {% include 'partials/footer_js.tpl' %}

        {% block custom_js %}{% endblock %}

        {% include 'partials/notification.tpl' %}
        {% include 'partials/ga.tpl' %}
    </body>
=======
<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!-->
<html xmlns:og="http://opengraphprotocol.org/schema/" xmlns:fb="http://www.facebook.com/2008/fbml" class="no-js" lang="{{ AppgetLocale }}">
<!--<![endif]-->
    <head>
        <title>{{ TITLETAG }}</title>
        <link href="{{ CANONICAL }}" rel="canonical">
        <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
        <meta name="viewport" content="width=device-width, initial-scale=1"/>
        <meta name="author" content="Viet Solution">
        <meta name="google-site-verification" content="{{ GOOGLE_SITE_VERIFICATION }}" bd-if="GOOGLE_SITE_VERIFICATION"/>
        <meta name="SKYPE_TOOLBAR" content="SKYPE_TOOLBAR_PARSER_COMPATIBLE" />
        <meta http-equiv="Content-Language" content="vi" />
        <meta name="title" content="{{ TITLE }}">
        <meta name="description" content="{{ META_DESCRIPTION | raw }}">
        <meta name="keyword" content="{{ META_KEYWORD }}">
        <base href="{{ BASE_URL }}" >
        <link rel="alternate" href="{{ BASE_URL }}" hreflang="vn-vi" />
        <!-- Place favicon.ico and apple-touch-icon.png in the root directory -->
        {% block custom_css %}{% endblock %}
        {% include 'partials/header_css.tpl' %}
        {# include 'partials/header_js.tpl' #}
        {# include 'partials/js.tpl' #}
    </head>
    <body dir='{{ LocalizationgetCurrentLocaleDirection }}' onload="initialize()">
        {% include 'partials/header.tpl' %}
        {% block breadcrumb %}
        {% include 'partials/breadcrumb.tpl' %}
        {% endblock %}

        {% block body %}{% endblock %}

        {% include 'partials/footer.tpl' %}
        {% include 'partials/footer_js.tpl' %}

        {% block custom_js %}{% endblock %}

        {% include 'partials/notification.tpl' %}
        {% include 'partials/ga.tpl' %}
    </body>
>>>>>>> 64722b36a35888b47a721b046d85af430aa1a85f
</html>