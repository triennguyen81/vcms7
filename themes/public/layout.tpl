<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!-->
<html xmlns:og="http://opengraphprotocol.org/schema/" xmlns:fb="http://www.facebook.com/2008/fbml" class="no-js" lang="{{ AppgetLocale }}">
<!--<![endif]-->
    <head>
        <title>{{ Themegettitle }}</title>
        {{ Headrender }}
        <link href="{{ RequestgetUri }}" rel="canonical">
        <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
        <meta name="viewport" content="width=device-width, initial-scale=1"/>
        <meta name="author" content="Viet Solution">
        <meta name="google-site-verification" content="{{ SettinggetGOOGLE_SITE_VERIFICATION }}" bd-if="SettinggetGOOGLE_SITE_VERIFICATION"/>
        <meta name="SKYPE_TOOLBAR" content="SKYPE_TOOLBAR_PARSER_COMPATIBLE" />
        <meta http-equiv="Content-Language" content="vi" />
        <link rel="alternate" href="http://{{ SERVER['SERVER_NAME'] }}/" hreflang="vn-vi" />
        <!-- Place favicon.ico and apple-touch-icon.png in the root directory -->
        {{ Themeassetcontainerheader_cssstyles }}
        {{ Themeassetqueueheader_cssstyles }}
        {{ Themepartialjs }}
    </head>
    <body dir='{{ LocalizationgetCurrentLocaleDirection }}'>
        {{ Themepartialheader }}

        {% block content %}{% endblock %}

        {{ Themepartialfooter }}

        {{ Themeassetqueuefooter_jsscriptsarrayasync}}
        {{ Themeassetcontainerfooter_jsscripts }}
        {{ Themepartialnotifications }}
        {{ Themepartialga }}
    </body>
</html>
