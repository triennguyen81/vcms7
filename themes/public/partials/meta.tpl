{# This file contain all standard meta tags combined by Viet Solution SEO team #}
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="author" content="{% setting global_meta_author = 'Viet Solution' %}">
{% if SETTING.s('global_google_site_verification') is not empty %}
<meta name="google-site-verification" content="{{ SETTING.s('global_google_site_verification') }}">
{% endif %}
<meta name="title" content="{{ TITLE|raw }}{% if REQUEST.get('page') %} - Trang {{ REQUEST.get('page') }} {% endif %} | {% lang global_title_web = 'Viet Solution' %}">
<meta name="description" content="{{ META_DESCRIPTION | raw}}">
{% if META_KEYWORD is not empty %}<meta name="keyword" content="{{ META_KEYWORD }}">{% endif %}
{# Uncomment the following if for which you want to implement
{% include 'partials/twitter.card.tpl' %}
{% include 'partials/fb.opengraph.tpl' %}
#}
