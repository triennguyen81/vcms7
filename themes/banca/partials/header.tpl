<aside id="header">
    <section class="container">
        <div class="header-top">
            <div class="row">
                <div class="col-md-8 col-md-offset-2" id="main-menu">
                    <div class="col-md-5 menu-left">
                    <nav id="max-menu-page" class="hidden-xs hidden-sm">
                        {{ MENU.render('menu-left') }}
                    </nav>
                    </div>
                    <section id="logo" class="col-md-2">
                        <a href="?p=home"><img class="img-responsive" src="{{PUBLIC_ASSETS_URL}}/img/logo.png" alt=""/></a>
                    </section><!-- #logo -->
                    <div class="col-md-5 menu-right">
                    <nav id="max-menu-page" class="hidden-xs hidden-sm">
                        {{ MENU.render('menu-right') }}
                    </nav>
                    </div>
                </div>
            </div><!-- .row-0 -->
        </div>  
        <nav id="nav-menu-page" class="open-m-extend visible-xs visible-sm" data-fix-extend="#min-menu-page">
            <button class="btn btn-info btn-md"><i class="fa fa-navicon"></i></button>
        </nav><!-- #nav menu page --> 
        <div class="m-extend-overlay close-m-extend"></div>
        <nav id="min-menu-page" class="m-extend m-extend-fix-left">
            <div class="title"><a href="?p=home"><img class="img-responsive" src="{{PUBLIC_ASSETS_URL}}/img/logo.png" alt=""/></a></div>
            {{ MENU.render('main-menu') }}
            <div class="exit close-m-extend" data-fix-extend="#min-menu-page">
                <i class="zmdi zmdi-close zmdi-hc-fw"></i>
            </div>
        </nav><!-- #min-menu-page -->
    </section>  
</aside><!-- #header -->

