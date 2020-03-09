{% if SETTING.s('google_amp_in_dev', 1) != 1 %}
    {% if REQUEST.vs(0) is empty %}{% include 'assets/css/bootstrap/amp/home.css' %}
    {% else %}
        {% include 'assets/css/bootstrap/amp/'~REQUEST.vs(0)~(REQUEST.vs(1) is not empty and REQUEST.vs(1) != 'index'?'.'~REQUEST.vs(1))~'.css' %}
    {% endif %}
    {% include 'assets/css/fonts.css' %}
    {% include 'assets/css/'~SETTING.s('global_public_style','default')~'/global.css' %}
{% else %}
    <link href="{{ PUBLIC_ASSETS_URL }}css/bootstrap.css" rel="stylesheet"/>
    <link href="{{ PUBLIC_ASSETS_URL }}css/fonts.css" rel="stylesheet" />
    <link href="{{ PUBLIC_ASSETS_URL }}css/{{ SETTING.s('global_public_style','default') }}/global.css" rel="stylesheet" />
{% endif %}
