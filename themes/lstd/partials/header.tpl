<header id="header">
    <section id="banner">
        <div class="container">
            <div class="col-md-12 col-lg-10 wrapper">
                <div class="row">
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-3">
                        <div class="row">
                            <a id="logo" href=""><img class="img-responsive" src="{{ PUBLIC_ASSETS_URL }}img/logo.png" alt=""/></a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-sm-6 col-xs-6">
                        <div id="company">
                             <div class="hidden-md hidden-lg hidden-xs"><img src="{{ PUBLIC_ASSETS_URL }}img/company.png" /></div>
                            <div class="visible-md visible-lg">
                                <object classid="clsid:D27CDB6E-AE6D-11cf-96B8-444553540000" codebase="http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=6,0,29,0" width="481" height="111">
                                    <param name="movie" value="{{ PUBLIC_ASSETS_URL }}img/danzko_new.swf">
                                    <param name="wmode" value="transparent" />
                                    <param name="quality" value="high">
                                    <embed wmode="transparent" src="{{ PUBLIC_ASSETS_URL }}img/danzko_new.swf" quality="high" pluginspage="http://www.macromedia.com/go/getflashplayer" type="application/x-shockwave-flash" width="481" height="111"></embed>
                                </object>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-4 col-sm-3">
                        <div class="social">
                            <ul>
                                <li><a href="{{ SETTING.s('global_social_facebook',"https://www.facebook.com/vietsol.net") }}"><i class="fa fa-facebook"></i></a></li>
                                <li><a href="{{ SETTING.s('global_social_twitter',"https://twitter.com/vietsolution") }}"><i class="fa fa-twitter"></i></a></li>
                                <li><a href="{{ SETTING.s('global_social_google',"https://plus.google.com/+VietsolNet") }}"><i class="fa fa-google-plus"></i></a></li>
                            </ul>
                        </div>
                        <div class="hotline">
                            <a href="/tong-dai-tu-van-luat" target="_blank" title="hotline"><img alt="hotline" src="{{ PUBLIC_ASSETS_URL }}img/247call.png"  width="235" height="95" /></a>
                        </div><!-- .hotline -->
                    </div><!-- .wrap-cart -->
                </div>
            </div>
        </div><!-- .container -->
    </section><!-- #banner -->
    <section id="topmenu">
        <div class="container">
            <div class="col-md-12 col-lg-10 wrapper">
                <div class="row">
                    <nav>
                        {{ MENU.render('topmenu','Menu/topmenu') }}
                        <div id="quick-search">
                            <form action="{{ BASE_URL }}{{ BASE_INDEX }}article/search">
                                <input name="keyword" type="text" placeholder="{{ LANG.t('global_search_placeholder',"Tìm kiếm") }}" />
                                <button class="search-icon" type="submit" />
                            </form>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </section>
</header><!-- #header -->
