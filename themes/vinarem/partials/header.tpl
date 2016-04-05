<nav id="main-nav" class="make-me-a-panel navmenu navmenu-fixed-left offcanvas" data-direction="right" data-distanceX="225px" data-clickSelector=".toggle-nav" data-touchSelector=".toggle-nav">
    <div class="menu">{{ MENU.render('topmenu') }}</div>
</nav>
<header id="header">
       <div class="main_header">
            <div class="row margin0">
                <div class="logo col-xs-4 col-sm-5 col-md-3 col-lg-4 padding0">
                    <a href=""><img src="http://www.vinarem.com/public/uploads/files/logo/1_VINAREM-LOGO.png"></a>
                    <span class="slogan"> {{ LANG.t('home_slogan',"Không gian quyến rủ") }}</span>
                </div>
            </div>
            <div class="menu col-xs-8 col-sm-7 col-md-9 col-lg-8 padding0">
                <div class="hotline">
                    <div class="pp">
                        <span class="texthotline">Hotline: </span><span class="number"><!--hot line--></span>
                    </div>
                    <!--support-->
                    <form name="Fsearch" id="Fsearch" class="Fsearch" action="action form" method="GET">
                        <input type="text" name="title" id="title" class="inputSearch" placeholder="Tìm kiếm ..." />
                    </form>
                </div>
                <nav class="hidden-sm hidden-xs">
                    {{ MENU.render('topmenu') }}{{ CATEGORY.render('product') }}{{ CATEGORY.render('article') }}
                </nav>
                <a href="#" class="toggle-nav">
                    <span class="burger-x"></span>
                </a>
            </div>
        </div>
    </div>
</header>