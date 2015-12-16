<header class="header">
    <a href="{{URL::to('/')}}" class="logo" target="_blank">
        <!-- Add the class icon to your logo image or logo icon to add the margining -->
        {{Lang::get('app.name')}}
    </a>
    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top" role="navigation">
        <!-- Sidebar toggle button-->
        <a href="#" class="navbar-btn sidebar-toggle" data-toggle="offcanvas" role="button">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
        </a>
        <div id="feed" class="navbar-left">
            <ul id="feed-container" class="nav navbar-nav"></ul>
        </div>
        <div class="navbar-right">
            <ul class="nav navbar-nav">
                <!-- Notifications: style can be found in dropdown.less -->
                <li class="dropdown notifications-menu">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <i class="glyphicon glyphicon-globe"></i>
                        @foreach(Localization::getSupportedLocales() as $localeCode => $properties)
                            @if($localeCode == Localization::getCurrentLocale())
                                {{{ $properties['native'] }}}
                            @endif
                        @endforeach
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <!-- inner menu: contains the actual data -->
                            <ul class="menu">
                                @foreach(Localization::getSupportedLocales() as $localeCode => $properties)
                                <li>
                                    <a rel="alternate" hreflang="{{$localeCode}}" href="{{Localization::getLocalizedURL($localeCode) }}/">
                                        <i class="fa danger">{{$localeCode}} </i>  {{{ $properties['native'] }}}
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                        </li>
                        <li class="footer"></li>
                    </ul>
                </li>
                <!-- User Account: style can be found in dropdown.less -->
                <li class="dropdown user user-menu">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <i class="fa fa-user"></i>
                        <span>{{User::name()}}<i class="caret"></i></span>
                    </a>
                    <ul class="dropdown-menu">
                        <!-- Menu Footer-->
                        <li class="user-footer">
                            <div class="pull-left">
                                <a href="{{URL::to('admin/user/user/'.User::id().'/edit')}}" class="btn btn-default btn-flat">{{Lang::get('menu.profile')}}</a>
                            </div>
                            <div class="pull-right">
                                <a href="{{URL::to('/admin/logout')}}" class="btn btn-default btn-flat">{{Lang::get('menu.signout')}}</a>
                            </div>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
</header>
{{ Theme::asset()->container('footer')->usePath()->add('header', 'js/index/header.js')}}