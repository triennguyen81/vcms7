<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
<meta http-equiv=""Content-Type"" content=""text/html; charset=utf-8"" />
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<meta name="author" content="{% setting global_meta_author = 'Quốc Anh IEC' %}">
{% if SETTING.s('global_google_site_verification') is not empty %}
<meta name="google-site-verification" content="{{ SETTING.s('global_google_site_verification') }}"/>
{% endif %}
<meta http-equiv="Content-Language" content="{{ LANG.getLanguage.getCode }}" />
<meta name="title" content="{{ TITLE | raw }} {% if REQUEST.get('page') %} - Trang {{ REQUEST.get('page') }} {% endif %} | {% lang global_title_web='Quốc Anh IEC' %}">
<meta name="description" content="{{ META_DESCRIPTION | raw}}">
{% include 'partials/twitter.card.tpl' %}
{% include 'partials/fb.opengraph.tpl' %}
