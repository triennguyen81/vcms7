{% extends 'layout.tpl' %}

{% block custom_css %}
{% endblock %}

{% block header %}
    {% lang frontpage_header_livechat = "Live chat support" %}
{% endblock %}

{% block body %}
<div class="row">
    <div class="col-lg-12">
        <iframe src="{{ SETTING.s('frontpage_livechat_iframe_url', ROOT_URL ~ 'livechat/index.php/user/site_admin/login') }}" width="100%" height="1000px"></iframe>
    </div>
</div>
{% endblock %}

{% block custom_js %}
{% endblock %}