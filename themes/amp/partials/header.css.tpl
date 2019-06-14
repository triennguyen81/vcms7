{% if SETTING.s('google_amp_in_dev', 1) != 1 %}
    <style amp-custom>
    {% include 'assets/css/fontawesome.css' %}
    {% include 'assets/css/bootstrap/bootstrap.css' %}
    {% include 'assets/css/global.css' %}
    </style>
{% else %}
    <link href="{{ PUBLIC_ASSETS_URL }}css/fontawesome.css" rel="stylesheet"/>
    <link href="{{ PUBLIC_ASSETS_URL }}css/bootstrap/bootstrap.css" rel="stylesheet"/>
    <link href="{{ PUBLIC_ASSETS_URL }}css/global.css" rel="stylesheet" />
{% endif %}
