<!DOCTYPE html>
<html amp lang="{{ LANG.getLanguage.getCode }}">
    <head>
        <title>{{ TITLETAG }}</title>
        <meta charset="utf-8">
        {% include 'partials/header.js.tpl' %}
        {% block custom_js %}{% endblock %}
        {% include 'partials/link.rel.tpl' %}
        <meta name="viewport" content="width=device-width,minimum-scale=1,initial-scale=1">
        {% include 'partials/header.css.tpl' %}
        {% block custom_css %}{% endblock %}
        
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
