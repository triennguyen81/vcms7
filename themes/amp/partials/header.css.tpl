<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" type="text/css"/>
{% if SETTING.s('google_amp_in_dev', 1) != 1 %}
    {# {% include 'assets/css/vsamp.fontawesome.css' %} #}
    {% include 'assets/css/vsamp.bootstrap.css' %}
    {% include 'assets/css/fonts.css' %}
    {% include 'assets/css/'~SETTING.s('global_public_style','default')~'/global.css' %}
{% else %}
    {# <link href="{{ PUBLIC_ASSETS_URL }}css/vsamp.fontawesome.css" rel="stylesheet"/> #}
    <link href="{{ PUBLIC_ASSETS_URL }}css/vsamp.bootstrap.css" rel="stylesheet"/>
    <link href="{{ PUBLIC_ASSETS_URL }}css/fonts.css" rel="stylesheet" />
    <link href="{{ PUBLIC_ASSETS_URL }}css/{{ SETTING.s('global_public_style','default') }}/global.css" rel="stylesheet" />
{% endif %}
