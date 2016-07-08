<header>
    <div id="header">
        <section class="container">
            <div class="row">
                <div class="col-md-4 logo">
                    <h1>
                        <a href="{{ BASE_URL }}">
                            <img src="{{ PUBLIC_ASSETS_URL }}img/logo.png" alt="">
                        </a>
                    </h1>
                </div>
                <!--end logo -->
                <div class="col-md-8">
                    <div class="header-top">
                        <div class="header-top-left">
                            <h5>{{ LANG.t('header_title',' <span>POOL & SPA</span> - Total Solution' ) | raw }}</h5>
                            <p>{{ LANG.t('header_desc',' Giải pháp toàn diện Hồ bơi & Spa') }}</p>
                        </div>
                        <div class="header-top-center">
                            <img src="{{ PUBLIC_ASSETS_URL }}img/icon-phone.png" alt="">
                            <div class="phone-number">
                                <p> {{ LANG.t('header_phone',' 0913 717 127') }}</p>
                                <p>{{ LANG.t('header_phone1',' 0916 699 412') }}</p>
                            </div>
                        </div>
                        <div class="header-top-right">
                            <form class="form-search" method="post" action="{{ BASE_URL }}product/search">
                                <input id="txt_search" name="kw" type="text" placeholder="{% lang global_search_product = 'Tìm sản phẩm' %} ..." class="form-control-search" value="{{ productSearchKeyword }}">
                                <button id="bt_search" type="submit" name="submit"><i class="fa fa-search"></i></button>
                            </form>                            
                        </div>
                        
                    </div>
                    <div class="main-menu-nav" id="menu-page">
                        <nav id="max-menu-page" class="hidden-xs hidden-sm">
                            {{ MENU.render('main-menu') }}
                        </nav>
                    </div>
                    <div class="language">
                    {% set lang=SESSION.get('public_language_id') %}
                        <ul>
                            <li {% if langCode=='vi' %}class='active'{%endif%}>
                                <a href="{{ BASE_URL }}"><img src="{{ PUBLIC_ASSETS_URL }}img/vn.jpg" alt=""></a>
                            </li>
                            <li {% if langCode=='en' %}class='active'{%endif%}>
                                <a href="{{ BASE_URL }}en"><img src="{{ PUBLIC_ASSETS_URL }}img/en.jpg" alt=""></a>
                            </li>
                        </ul>
                    </div>
                    
                </div>
            </div>

            <nav id="nav-menu-page" class="open-m-extend hidden-lg hidden-md" data-fix-extend="#min-menu-page">
                <button class="btn btn-info btn-lg"><i class="fa fa-navicon"></i></button>
            </nav><!-- #nav menu page -->

            <div class="m-extend-overlay close-m-extend"></div>

            <nav id="min-menu-page" class="m-extend m-extend-fix-left">
                <div class="title">{{ LANG.t('header_min_menu','Menu') }}</div>
                {{ MENU.render('main-menu') }}

                <div class="exit close-m-extend" data-fix-extend="#min-menu-page">
                    <i class="fa fa-times"></i>
                </div>
            </nav><!-- #min-menu-page -->
            
        </section>
            <div id="sub-menu-sp" class="sub-menu">
                <section class="container">
                    <ul class="sub-cat-menu">
                        {% set url = PATH.getAlias(REQUEST.vs()) %}
                        {% set previousLevel = 0 %} {# khởi tạo level để so sánh #}
                        {% set openUl = 0 %} {# biến để track có bao nhiêu ul được mở #}
                        {% set openLi = 0 %} {# biến để track có bao nhiêu li được mở #}
                        {% for item in childCatMenu %}
                            {% if item.getLevel == 0 %}
                                {% set itemLv0 = item %}
                            {% endif %}
                            {# menu hiện tại ngang cấp với menu trước, đóng li #}
                            {% if item.getLevel == previousLevel and openLi > 0 %}</li>
                                {% set openLi = openLi-1 %}
                            {% endif %}
                            {# menu hiện tại không ngang cấp, không phải menu con => nhảy cấp #}
                            {% if (item.getLevel < previousLevel) %}
                                {% set jumpLevel = previousLevel-item.getLevel %} {# tính toán số cấp nhảy #}
                                {% for i in 1..jumpLevel %}
                            </li></ul></li>
                                    {% set openUl=openUl-1 %}
                                    {% set openLi=openLi-2 %}
                                {% endfor %}
                            {% endif %}
                            {# menu hiện tại là menu con của menu trước, mở thêm ul #}
                            {% if item.getLevel == previousLevel+1 %}
                            {% set openUl = openUl+1 %}
                            <ul class="sub2-menu">
                            {% endif %}
                            <li class="current">
                                <a href="{{ BASE_URL ~ item.getPath }}" title="{{ item.getTitle }}">
                                    {{ item.getTitle }}
                                </a>
                            {% set openLi = openLi+1 %}
                            {% set previousLevel = item.getLevel %}
                        {% endfor %}
                        {% if openUl > 0 %}
                            {% for j in 1..openUl %}
                            </li></ul>
                            {% set openLi=openLi-1 %}
                            {% endfor %}
                        {% endif %}
                        {% if openLi %}{% for k in 1..openLi %}</li>{% endfor %}{% endif %}
                    </ul><!-- .lv1 -->
                </section>
            </div>
        <div class="clearfix"></div>
    </div>
</header>
