{% extends 'layout.tpl' %}
{% block custom_js %}
<script async custom-element="amp-carousel" src="https://cdn.ampproject.org/v0/amp-carousel-0.1.js"></script>
{% endblock %}
{% block breadcrumb %}
{% endblock %}
{% block body %}
<main>
    <div class="app-download container">
        <div class="app-download-item"><a target="_blank" rel="nofollow noopener" href="{% lang link_chplay = '' %}" title="Google Play - Tải game bắn cá đổi thẻ cào từ Google Play">
            <amp-img width="284" height="98" layout="responsive" src="{{PUBLIC_ASSETS_URL}}/img/img-chplay.png" alt="Bắn cá đổi thưởng, xu, thẻ cào - Google Play"></amp-img>
            <noscript><img src="{{PUBLIC_ASSETS_URL}}/img/img-chplay.png" alt="Bắn cá đổi thưởng, xu, thẻ cào - Google Play" /></noscript>
        </a></div>
        <div class="app-download-item"><a target="_blank" rel="nofollow noopener" href="{% lang link_playnow = '' %}" title="Chơi ngay - Chơi ngay bắn cá đổi thưởng online">
            <amp-img width="284" height="98" layout="responsive"src="{{PUBLIC_ASSETS_URL}}/img/img-playnow.png" alt="Bắn cá đổi thưởng, xu, thẻ cào - Web"></amp-img>
            <noscript><img src="{{PUBLIC_ASSETS_URL}}/img/img-playnow.png" alt="Bắn cá đổi thưởng, xu, thẻ cào - Web" /></noscript>
        </a></div>
        <!-- <li><a href="{% lang link_facebook = '' %}"><img src="{{PUBLIC_ASSETS_URL}}/img/img-facebook.png" alt="Bắn cá đổi thưởng, xu, thẻ cào - Facebook"></a></li> -->
        <div class="app-download-item"><a target="_blank" rel="nofollow noopener" href="{% lang link_appstore = '' %}" title="Apple iOS - Tải game Bắn cá đổi xu từ Apple Store">
            <amp-img width="284" height="98" layout="responsive" src="{{PUBLIC_ASSETS_URL}}/img/img-appstore.png" alt="Bắn cá đổi thưởng, xu, thẻ cào - Appstore iOS"></amp-img>
            <noscript><img src="{{PUBLIC_ASSETS_URL}}/img/img-appstore.png" alt="Bắn cá đổi thưởng, xu, thẻ cào - Appstore iOS" /></noscript>
        </a></div>
        <div class="app-download-item"><a target="_blank" rel="nofollow noopener" href="{% lang link_apk = '' %}" title="Android - Tải ngay game bắn cá online cho Android">
            <amp-img width="284" height="98" layout="responsive" src="{{PUBLIC_ASSETS_URL}}/img/img-apk.png" alt="Bắn cá đổi thưởng, xu, thẻ cào - APK"></amp-img>
            <noscript><img src="{{PUBLIC_ASSETS_URL}}/img/img-apk.png" alt="Bắn cá đổi thưởng, xu, thẻ cào - APK" /></noscript>
        </a></div>
        <!-- <li><a href="{% lang link_wp = '' %}"><img src="{{PUBLIC_ASSETS_URL}}/img/img-wp.png" alt=""></a></li> -->
        <div class="clearfix"></div>
    </div>
    <amp-carousel type="slides" layout="responsive" width="738" height="361" autoplay>
        {% for img in FILE.get(banner) %}
            {% if img.link is not empty %}
            <a href="{{ img.link }}" title="{{ img.title }}">
                <amp-img layout="responsive" width="738" height="361" src="{{ img.getThumbURL(738,361,2) }}" alt="{{ img.alt }}"></amp-img>
                <img src="{{ img.getThumbURL(768,376,2) }}" alt="{{ img.alt }}" />
            </a>
            {% else %}
            <amp-img layout="responsive" width="738" height="361" src="{{ img.getThumbURL(738,361,2) }}" alt="{{ img.alt }}"></amp-img>
            <img src="{{ img.getThumbURL(768,376,2) }}" alt="{{ img.alt }}" />
            {% endif %}
        {% endfor %}
    </amp-carousel>
    <div class="home-content">
        <div class="container">
            <div class="home-content-detail">
                {{ about.getContent | raw }}
            </div>
        </div>
    </div>
</main>
<aside class="container home-aside">
    <h1>Tin tức bắn cá đổi thưởng</h1>
    {% set articles = recentArticles %}
    {% include 'Article/related.articles.tpl' %}
</aside>
{% endblock body %}
