{% if SETTING.s('google_amp_in_dev', 1) != 1 %}
    {% include 'assets/css/vsamp.fontawesome.css' %}
    {% include 'assets/css/vsamp.bootstrap.css' %}
    {% include 'assets/css/global.css' %}
{% else %}
    <link href="{{ PUBLIC_ASSETS_URL }}css/vsamp.fontawesome.css" rel="stylesheet"/>
    <link href="{{ PUBLIC_ASSETS_URL }}css/vsamp.bootstrap.css" rel="stylesheet"/>
    <link href="{{ PUBLIC_ASSETS_URL }}css/global.css" rel="stylesheet" />
{% endif %}
