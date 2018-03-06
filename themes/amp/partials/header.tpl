<header>
    <nav id="nav-menu-page">
        Game Bắn Cá Đổi Thưởng <button on="tap:main-menu.toggle" class="ampstart-btn caps m2">Menu</button>
    </nav><!-- #nav menu page -->
    <amp-sidebar id="main-menu" layout="nodisplay" side="left">
        <div class="logo"><a href="{{ BASE_URL }}">
            <amp-img width="40" height="40" src="{{PUBLIC_ASSETS_URL}}img/logo.png" alt="Bắn cá đổi thưởng, bắn cá siêu thị, đổi xu, đổi thẻ cào"></amp-img>
            <noscript><img class="img-responsive" src="{{PUBLIC_ASSETS_URL}}img/logo.png" alt="Bắn cá đổi thưởng, bắn cá siêu thị, đổi xu, đổi thẻ cào"/></noscript>
        </a></div>
        {{ MENU.render('mainmenu') }}
        <div class="close">
            <button on="tap:main-menu.close" class="ampstart-btn caps m2"><i class="fa fa-2x fa-close"></i></button>
        </div>
    </amp-sidebar>
</header><!-- #header -->
