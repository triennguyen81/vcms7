<header class="main-header">
    <!-- Logo -->
    <a href="{{ VS_VENDOR_URL }}AdminLTE/index2.html" class="logo">
        <!-- mini logo for sidebar mini 50x50 pixels -->
        <span class="logo-mini"><b>A</b>LT</span>
        <!-- logo for regular state and mobile devices -->
        <span class="logo-lg"><b>{{ SETTING.s('global_cms_title', 'VCMS 6.0') }}</b></span>
    </a>
    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top" role="navigation">
        <!-- Sidebar toggle button-->
        <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
        </a>
        <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">
                <!-- User Account: style can be found in dropdown.less -->
                <li class="dropdown user user-menu">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <span class="hidden-xs">{{ SESSION.get('admin_first_name') }}</span>
                    </a>
                    <ul class="dropdown-menu">
                        <!-- Menu Footer-->
                        <li class="user-footer">
                            {% if SESSION.get('admin_id') != 'root' %}
                            <div class="pull-left">
                                <a href="{{ MODULE_URL }}edit/{{ SESSION.get('admin_id') }}" class="btn btn-default btn-flat">{{ LANG.t('admin_myaccount','Tài khoản') }}</a>
                            </div>
                            {% endif %}
                            <div class="pull-right">
                                <a href="{{ BASE_URL }}{{ BASE_ADMIN }}{{ BASE_MODULE }}/logout" class="btn btn-default btn-flat">{{ LANG.t('admin_logout','Thoát') }}</a>
                            </div>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
</header>