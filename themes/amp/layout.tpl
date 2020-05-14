<!DOCTYPE html>
<html amp lang="{{ LANG.getLanguage.getCode }}">
    <head>
        <title>{{ TITLETAG }}</title>
        <meta charset="utf-8">
        {% include 'partials/header.js.tpl' %}
        {% block custom_js %}{% endblock %}
        {% include 'partials/link.rel.tpl' %}
        <meta name="viewport" content="width=device-width,minimum-scale=1,initial-scale=1">
        <style amp-boilerplate>body{-webkit-animation:-amp-start 8s steps(1,end) 0s 1 normal both;-moz-animation:-amp-start 8s steps(1,end) 0s 1 normal both;-ms-animation:-amp-start 8s steps(1,end) 0s 1 normal both;animation:-amp-start 8s steps(1,end) 0s 1 normal both}@-webkit-keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}@-moz-keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}@-ms-keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}@-o-keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}@keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}</style><noscript><style amp-boilerplate>body{-webkit-animation:none;-moz-animation:none;-ms-animation:none;animation:none}</style></noscript>
        <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" type="text/css"/>
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,400i,600,600i,700,700i|Roboto:400,400i,500,500i,700,700i&display=swap&subset=vietnamese" rel="stylesheet">
        {% if SETTING.s('google_amp_in_dev', 1) != 1 %}<style amp-custom>{% endif %}
        {% include 'partials/header.css.tpl' %}
        {% block custom_css %}{% endblock %}
        {% if SETTING.s('google_amp_in_dev', 1) != 1 %}</style>{% endif %}
    </head>
    <body id="body">
        {% if SETTING.s('google_amp_tag_manager_id') is not empty %}
        <!-- Google Tag Manager -->
	<amp-auto-ads type="adsense" data-ad-client="ca-pub-3125364042242234">
	</amp-auto-ads>
        <amp-analytics config="https://www.googletagmanager.com/amp.json?id={{ SETTING.s('google_amp_tag_manager_id') }}&gtm.url=SOURCE_URL" data-credentials="include"></amp-analytics>
        {% endif %}
        {% include 'Menu/mobile.tpl' %}
        {% block body_children %}{% endblock %}
        <div id="main-wrapper" [class]="mainMenuOpen?'open':''">
            {% include 'partials/header.tpl' %}
            {% block breadcrumb %}{% include 'partials/breadcrumb.tpl' %}{% endblock %}
            {% block body %}{% endblock %}
            {% include 'partials/footer.tpl' %}
        </div>
    </body>
</html>
