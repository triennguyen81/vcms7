<!--header-->
<header>
    <div class="container">
       <div id="logo">
            <a title="{{ SETTING.s('global_website_name',"Viet Solution") }} - {{ SETTING.s('global_slogan',"Dẫn đầu khác biệt") }}" href="{{ BASE_URL }}">
                <amp-img layout="responsive" width="286" height="78" alt="{{ SETTING.s('global_website_name',"Viet Solution") }} - {{ SETTING.s('global_slogan',"Dẫn đầu khác biệt") }}" src="{{ PUBLIC_ASSETS_URL }}img/logo.png"></amp-img>
                <noscript><img width="286" height="78" alt="{{ SETTING.s('global_website_name',"Viet Solution") }} - {{ SETTING.s('global_slogan',"Dẫn đầu khác biệt") }}" src="{{ PUBLIC_ASSETS_URL }}img/logo.png" /></noscript>
            </a>
       </div>
       <address>
            <a href="tel:+84983522344"><p><span>{% lang global_hotline = 'Hotline' %}: </span><span>{{ SETTING.s('global_hotline',"0936 567 345") }}</span></p></a>
       </address>
       <div class="clear"></div>
    </div>
    <nav id="nav-menu-page">
        <button on="tap:main-menu.toggle" class="ampstart-btn caps m2">Menu</button>
    </nav><!-- #nav menu page -->
</header>
<!-- #header -->
{{ MENU.render('main') }}
