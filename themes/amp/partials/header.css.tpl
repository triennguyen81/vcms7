{% if SETTING.s('google_amp_in_dev', 1) != 1 %}
    {% if REQUEST.vs(0) is empty %}{% include 'assets/css/bootstrap/amp/dist/home.css' %}
    {% else %}
        {% include 'assets/css/bootstrap/amp/dist/'~REQUEST.vs(0)~(REQUEST.vs(1) is not empty and REQUEST.vs(1) != 'index'?'.'~REQUEST.vs(1))~'.css' %}
    {% endif %}
    {% include 'assets/css/'~SETTING.s('global_public_style','default')~'/dist/global.css' %}
{% else %}
    <link href="{{ PUBLIC_ASSETS_URL }}css/bootstrap/dist/bootstrap.css" rel="stylesheet"/>
    <link href="{{ PUBLIC_ASSETS_URL }}css/{{ SETTING.s('global_public_style','default') }}/dist/global.css" rel="stylesheet" />
{% endif %}
