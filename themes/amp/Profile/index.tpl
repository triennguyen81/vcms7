{# Extends layout.tpl for global layout structure #}
{% extends 'layout.tpl' %}

{# The following redefined block to overwrite block that defined in layout.tpl #}
{% block custom_css %}
    {% if SETTING.s('google_amp_in_dev', 1) != 1 %}
    <style amp-custom>
        {% include 'assets/css/'~SETTING.s('global_public_style','default')~'/dist/category.css' %}
        {% include 'assets/css/'~SETTING.s('global_public_style','default')~'/dist/profile.css' %}
    </style>
    {% else %}
    <link href="{{ PUBLIC_ASSETS_URL }}css/{{ SETTING.s('global_public_style','default') }}/dist/category.css" rel="stylesheet"/>
    <link href="{{ PUBLIC_ASSETS_URL }}css/{{ SETTING.s('global_public_style','default') }}/dist/profile.css" rel="stylesheet"/>
    {% endif %}
{% endblock custom_css %}

{% block body %}
<main class="container">
    <div class="row">
        <div class="col-md-8 col-sm-7 category">
            <h1>Tác giả - Biên tập viên</h1>
            {% for profile in profiles %}
            <div class="author-item d-flex align-items-start mb-4 p-2">
                {% if FILE.hasFeatured(profile) %}
                <a class="flex-shrink-0 mr-2" href="{{ ROOT_URL }}{{ profile.getItemSlug }}">
                    <amp-img width="96" height="96" src="{{ FILE.getFeatured(profile).getThumbURL(96,96,6) }}"></amp-img>
                    <noscript><img src="{{ FILE.getFeatured(profile).getThumbURL(96,96,6) }}"></noscript>
                </a>
                {% endif %}
                <div class="info">
                    <a href="{{ ROOT_URL }}{{ profile.getItemSlug }}"><strong>{{ profile.fullname }}</strong></a>
                    <p class="mb-1">{{ profile.getIntro }}</p>
                    <div class="d-flex flex-wrap">
                        {% for link in profile.links %}
                        <a class="btn-social btn btn-info" href="{{ link.getUrl }}"><i class="fa {{ link.getIcon }}"></i></a>
                        {% endfor %}
                    </div>
                </div>
            </div>
            {% endfor %}
            {% include 'partials/paging.tpl' %}
        </div>
        <div class="col-md-4 col-sm-5" id="sidebar">
            {% include 'partials/sidebar.tpl' %}
        </div>
    </div>
</main>
{% endblock body %}

{% block custom_js %}
<!-- Javascript include here for home page only -->
{% endblock custom_js %}
