<style amp-boilerplate>body{-webkit-animation:-amp-start 8s steps(1,end) 0s 1 normal both;-moz-animation:-amp-start 8s steps(1,end) 0s 1 normal both;-ms-animation:-amp-start 8s steps(1,end) 0s 1 normal both;animation:-amp-start 8s steps(1,end) 0s 1 normal both}@-webkit-keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}@-moz-keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}@-ms-keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}@-o-keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}@keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}</style><noscript><style amp-boilerplate>body{-webkit-animation:none;-moz-animation:none;-ms-animation:none;animation:none}</style></noscript>
<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" type="text/css"/>
<link href="https://fonts.googleapis.com/css?family=Open+Sans:400,400i,600,600i,700,700i|Roboto:400,400i,500,500i,700,700i&display=swap&subset=vietnamese" rel="stylesheet">

{% if SETTING.s('google_amp_in_dev', 1) != 1 %}
<style amp-custom>

    {% if REQUEST.vs(0) is empty %}{% include 'assets/css/bootstrap/amp/dist/home.css' %}
    {% else %}
        {% include 'assets/css/bootstrap/amp/dist/'~REQUEST.vs(0)~(REQUEST.vs(1) is not empty and REQUEST.vs(1) != 'index'?'.'~REQUEST.vs(1))~'.css' %}
    {% endif %}
    {% include 'assets/css/'~SETTING.s('global_public_style','default')~'/dist/global.css' %}
</style>
{% else %}
    <link href="{{ PUBLIC_ASSETS_URL }}css/bootstrap/dist/bootstrap.css" rel="stylesheet"/>
    <link href="{{ PUBLIC_ASSETS_URL }}css/{{ SETTING.s('global_public_style','default') }}/dist/global.css" rel="stylesheet" />
{% endif %}
