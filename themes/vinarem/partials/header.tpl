<header id="header">
    <div class="container">
        <div class="row">           
            <div class="col-md-4">
                <a href="{{BASE_URL}}"><img src="{{PUBLIC_ASSETS_URL}}/img/logo.png"></a>
                <span id="slogan">{% lang home_slogan = 'Không gian quyến rủ' %}</span>                
            </div>
            <div class="col-md-8">
                <div id="top">
                    <span id="hotline">{% lang home_hotline = 'Hotline' %}: <span>{% setting global_hotline = "0915 892 895" %}</span></span>
                    <div class="support">
                        {% for key, support in listSupportonline %}
                        <a href="skype:{{ support.getYahoo }}"><img src="{{PUBLIC_ASSETS_URL}}/img/yahoo.png"></a>
                        <a href="skype:{{ support.getSkype }}"><img src="{{PUBLIC_ASSETS_URL}}/img/skype.png"></a>
                        {% endfor %}
                    </div>
                    <form class="search">
                        <input type="text" placeholder="{{ LANG.t('home_search','Tìm kiếm...') }}" />
                        <button type="submit" ><i class="fa fa-search"></i></button>
                    </form>
                    <nav id="nav-menu-page" class="open-m-extend visible-xs visible-sm" data-fix-extend="#min-menu-page">
                        <button class="btn btn-info btn-md"><i class="fa fa-navicon"></i></button>
                    </nav><!-- #nav menu page -->                    
                </div>
                 {{ MENU.render('main') }}
            </div>
        </div><!-- .row-0 -->
    </div>
</header><!-- #header -->

