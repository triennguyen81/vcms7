<header>
    <div class="container">
        <div class="row">
            <div class="col-md-4 d-md-block d-none">
                <a href="{{ BASE_URL }}">
                    <amp-img alt="{{ SETTING.s('global_website_name', 'Thị trường today') }} logo" width="265" height="90" src="{{ ROOT_URL }}{{ SETTING.s('global_header_logo', '') }}"></amp-img>
                    <noscript><img alt="{{ SETTING.s('global_website_name', 'Thị trường today') }} logo" class="img-fluid" width="265" height="90" src="{{ ROOT_URL }}{{ SETTING.s('global_header_logo', '') }}"/></noscript>
                </a>
            </div>
            <div class="col-md-8 col-12">
            {% for banner in FILE.get(bannerHeaderAds) %}
                {% if banner.isFeatured %}
                    {% if banner.link is not empty %}<a title="{{ banner.title }}" href="{{ banner.link }}">{% endif %}
                    <amp-img alt="{{ banner.alt }}" width="828" height="90" layout="responsive" src="{{ banner.getThumbURL(728,90) }}"></amp-img>
                    <noscript><img alt="{{ banner.alt }}" class="img-fluid" src="{{ banner.getThumbURL(728,90) }}" /></noscript>
                    {% if banner.link is not empty %}</a>{% endif %}
                {% endif %}
            {% endfor %}
            </div>
        </div>
    </div>
    <nav id="main-nav">
        <div class="container">
            <div class="row">
                <div class="col-2"><button id="btn-mobile-menu" on="tap:main-menu.toggle,AMP.setState({mainMenuOpen: true})" class="ampstart-btn caps m2"><i class="fa fa-bars"></i></button></div>
                <div class="col-8 logo">
                    <a title="{{ SETTING.s('global_website_name', 'Thị Trường Today') }}" href="{{ ROOT_URL }}">
                        <amp-img alt="{{ SETTING.s('global_website_name', 'Thị trường today') }} logo mobile" width="153" height="52" src="{{ ROOT_URL }}{{ SETTING.s('global_footer_logo', '') }}"></amp-img>
                        <noscript><img alt="{{ SETTING.s('global_website_name', 'Thị trường today') }} logo mobile" class="img-fluid" src="{{ ROOT_URL }}{{ SETTING.s('global_footer_logo', '') }}"></noscript>
                    </a>
                </div>
            </div>
        </div>
    </nav>
</header>
