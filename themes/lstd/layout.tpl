<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!-->
<html xmlns:og="http://opengraphprotocol.org/schema/" xmlns:fb="http://www.facebook.com/2008/fbml" class="no-js" lang="{{ AppgetLocale }}">
<!--<![endif]-->
    <head>
        <title>{{ TITLETAG ~ LANG.t('global_title_suffix', ' | Luật Sư Thủ Đô') }}</title>
        <link href="{{ RequestgetUri }}" rel="canonical">
        <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
        <meta name="viewport" content="width=device-width, initial-scale=1"/>
        <meta name="author" content="Viet Solution">
        <meta name="title" content="{{ TITLE }}">
        <meta name="description" content="{{ META_DESCRIPTION | raw }}">
        <meta name="keyword" content="{{ META_KEYWORD }}">
        <meta http-equiv="Content-Language" content="vi" />
        <base href="{{ BASE_URL }}" >
        <link href="{{ CANONICAL }}" rel="canonical">
        <link rel="alternate" href="http://{{ SERVER['SERVER_NAME'] }}/" hreflang="vn-vi" />
        <!-- Place favicon.ico and apple-touch-icon.png in the root directory -->
        {% block custom_css %}{% endblock %}
        {% include 'partials/header_css.tpl' %}
        {% include 'partials/header_js.tpl' %}
        {% include 'partials/js.tpl' %}
    </head>
    <body dir='{{ LocalizationgetCurrentLocaleDirection }}'>
        {% include 'partials/header.tpl' %}
        <main id="main">
            <div class="container">
                <div class="col-md-12 col-lg-10 wrapper">
                    <div class="row">
                    {% block body %}{% endblock %}
                    {% block rightsidebar %}
                        {% include 'partials/rightsidebar.tpl' %}
                    {% endblock %}
                    </div>
                </div>
            </div><!-- .container -->
        </main><!-- #home-page -->
        {% include 'partials/footer.tpl' %}
        {% include 'partials/footer_js.tpl' %}
        {% block custom_js %}{% endblock %}
        {% include 'partials/notification.tpl' %}
        {% include 'partials/ga.tpl' %}
    </body>
</html>
