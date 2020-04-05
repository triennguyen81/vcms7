<header class="main-header">
    <!-- Logo -->
    <a href="{{ ROOT_URL }}{{ BASE_ADMIN }}" class="logo">
        <!-- mini logo for sidebar mini 50x50 pixels -->
        <span class="logo-mini">
            {% if SETTING.s('global_cms_logo_mini','') is not empty %}
                <img src="{{ SETTING.s('global_cms_logo_mini','') }}" />
            {% else %}VCMS{% endif %}
        </span>
        <!-- logo for regular state and mobile devices -->
        <span class="logo-lg">
            {% if SETTING.s('global_cms_logo','') is not empty %}
                <img src="{{ SETTING.s('global_cms_logo','') }}" />
            {% else %}<b>VCMS {{ constant('VERSION') }}</b>{% endif %}
        </span>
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
                {% if SETTING.s('admin_topmenu_view_public_website', 1) %}<li class="dropdown"><a href="{{ ROOT_URL }}{{ LANG.getContentLanguage.isDefault?'':LANG.getContentLanguage.getCode }}" target="_blank" title="{% lang global_visit_website_title = 'Xem trang chủ website của bạn' %}"><i class="fa fa-globe"></i> <span class="hidden-xs">{% lang global_visit_website = 'Xem website' %}</span></a></li>{% endif %}
                {% if LANGUAGES|length > 1 and SETTING.s('admin_topmenu_view_public_languages', 1) %}
                <li class="dropdown tasks-menu"><a data-toggle="dropdown" href="#" title="{{ LANG.t('global_content_language',"Bạn đang quản trị nội dung với ngôn ngữ") }} {{ LANG.getContentLanguage.getNative }}" class="dropdown-toggle"><i class="fa fa-language"></i> <span class="hidden-xs">{{ LANG.getContentLanguage.getNative }}</span></a>
                    <ul class="dropdown-menu">
                    <li class="header">{{ LANG.t('global_choose_content_language',"Chuyển ngôn ngữ quản trị") }}:</li>
                    {% for language in LANGUAGES %}
                    <li><a href="{{ BASE_URL }}language/change/{{ language.getId }}&url={{ REQUEST.vs() }}">{{ language.getName }} - {{ language.getNative }}</a></li>
                    {% endfor %}
                    </ul>
                </li>
                {% endif %}
                {% if ADMIN.hasPermission('admin/changemode') %}
                <li class="hidden-xs dropdown tasks-menu"><a data-toggle="dropdown" href="#" title="{% lang admin_mode_swicth = 'Chọn chế độ quản trị' %}" class="dropdown-toggle">{{ LANG.t('admin_mode',"Mode") }}</a>
                    <ul class="dropdown-menu">
                    <li class="header">{% lang admin_mode_choose = 'Chọn chế độ quản trị' %}:</li>
                    <li><a title="{% lang admin_mode_normal_title = 'Chế độ quản lý bình thường' %}" href="{{ BASE_URL }}admin/switchmode&mode=normal&url={{ REQUEST.vs }}">{{ LANG.t('admin_mode_normal',"Bình thường") }}</a></li>
                    <li><a title="{% lang admin_mode_menu_title = 'Chế độ quản menu admin' %}" href="{{ BASE_URL }}admin/switchmode&mode=adminmenu&url={{ REQUEST.vs }}">{{ LANG.t('admin_mode_menu',"Menu admin") }}</a></li>
                    <li><a title="{% lang admin_mode_language_title = 'Chế độ quản lý ngôn ngữ' %}" href="{{ BASE_URL }}admin/switchmode&mode=language&url={{ REQUEST.vs }}">{{ LANG.t('admin_mode_language',"Ngôn ngữ") }}</a></li>
                    <li><a title="{% lang admin_mode_permission_title = 'Chế độ quản lý phân quyền hệ thống' %}" href="{{ BASE_URL }}admin/switchmode&mode=permission&url={{ REQUEST.vs }}">{{ LANG.t('admin_mode_permission',"Phân quyền") }}</a></li>
                    </ul>
                </li>
                {% endif %}
                <!-- Quick permission setup -->
                {% if ADMIN.isRoot and ADMIN.hasPermission('permission/add') %}
                <li class="dropdown">
                    {% if ADMIN.isPermissionSetup(REQUEST.vs) %}
                    <a title="{% lang global_remove_permission = 'Gỡ bỏ đường dẫn này khỏi phân quyền' %}" href="{{ BASE_URL }}permission/remove&path={{ REQUEST.vs }}"><i class="fa fa-unlock-alt"></i></a>
                    {% else %}
                    <a title="{% lang global_add_permission = 'Thiết lập đường dẫn này vào phân quyền' %}" href="{{ BASE_URL }}permission/add&path={{ REQUEST.vs }}"><i class="fa fa-lock"></i></a>
                    {% endif %}
                </li>
                {% endif %}
                <!-- Helper function -->
                {% if HELPER.hasContent %}<li class="dropdown"><a title="{% lang global_helper_view = 'Xem hướng dẫn sử dụng' %}" data-toggle="modal" data-target="#modal-helper" href="#"><i class="fa fa-question-circle"></i></a></li>
                {% elseif ADMIN.hasPermission('helper/add') %}<li class="dropdown"><a title="{% lang global_no_helper = 'Trang này chưa có hướng dẫn sử dụng, bạn muốn tạo nội dung hướng dẫn?' %}" data-toggle="modal" data-target="#modal-helper" href="#"><i class="fa text-red fa-question-circle"></i></a></li>{% endif %}
                 <!-- {% if totalContactNew is not empty %} -->
                <!-- Messages: style can be found in dropdown.less-->
                <!-- <li class="dropdown messages-menu">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <i class="fa fa-envelope-o"></i>
                        <span class="label label-success">{{ totalContactNew }}</span>
                    </a>
                    <ul class="dropdown-menu">
                      <li class="header">Bạn có {{totalContactNew}} tin nhắn mới</li>
                      <li>

                        <ul class="menu">
                        {% for item in itemContact %}
                        {% if item.getView == 1 %}
                          <li>
                            <a href="vsadmin.php?vs=contact/view/{{ item.getId }}">
                              <div class="pull-left">
                                <i class="fa fa-envelope-o" aria-hidden="true"></i>
                              </div>
                              <h4>
                               {{item.getTitle}}
                                <small><i class="fa fa-clock-o"></i> {{item.getCreatedAt}}</small>
                              </h4>
                              <p>{{item.getContent}}</p>
                            </a>
                          </li>
                          {% endif %}
                          {% endfor %}

                        </ul>
                      </li>
                      <li class="footer"><a href="{{ADMIN_URL}}Contact">Xem toàn bộ tin nhắn</a></li>
                    </ul>
                </li> -->
                <!-- {% endif %} -->
                <!-- Notifications: style can be found in dropdown.less -->
                <!-- {% if ADMIN.isRoot %}     -->
                <!--  <li class="dropdown notifications-menu">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <i class="fa fa-bell-o"></i>
                        <span class="label label-warning">{{modules|length}}</span>
                    </a>
                    <ul class="dropdown-menu">
                      <li class="header">Có {{modules|length}} Module cần cập nhật phiên bản mới</li>
                      <li> -->
                        <!-- inner menu: contains the actual data -->
                        <!-- <ul class="menu">
                        {% for item in modules %}
                        <li>
                        <a title="{% lang noedit module_not_uptodate = 'Module này cần được cập nhật' %}" href="vsadmin.php?vs=module/upgrade/{{ item.getId }}"><i class="text-red fa-1x fa fa-refresh"></i><span>{{item.getTitle}}</span></a>
                          </li>
                        {% endfor %}
                        </ul>
                      </li>
                      <li class="footer"><a href="#">View all</a></li>
                    </ul>
                </li>
            {% endif %}  -->
            <!-- User Account: style can be found in dropdown.less -->
            <li class="dropdown user user-menu">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                    {% set avatar = FILE.getFeatured(ADMIN.profile) %}
                  <img src="{% if avatar.id > 0 %}{{ avatar.getThumbURL(25,25) }}{% else %}{{ ADMIN_THEME_URL }}assets/img/avatar_default.png{% endif %}" class="user-image" alt="User Image">
                  <span class="hidden-xs">{{ ADMIN.getLastName }} {{ ADMIN.getFirstName }}</span>
                </a>
                <ul class="dropdown-menu">
                  <!-- User image -->
                  <li class="user-header">
                    <img src="{% if avatar.id > 0 %}{{ avatar.getThumbURL(90,90) }}{% else %}{{ ADMIN_THEME_URL }}assets/img/avatar_default.png{% endif %}" class="img-circle" alt="User Image">
                    <p>
                      {{ ADMIN.getLastName }} {{ ADMIN.getFirstName }}
                      <small>{{ ADMIN.lastLogin }}</small>
                    </p>
                  </li>
                  <!-- Menu Body -->
                  <!-- Menu Footer-->
                  <li class="user-footer">
                    <div class="pull-left btn-group">
                      <a href="{{ BASE_URL }}admin" class="btn btn-default btn-flat"><i class="fa fa-user"></i> {% lang admin_myaccount = 'Tài khoản' %}</a>
                      <a href="{{ BASE_URL }}profile" class="btn btn-default btn-flat" title="{% lang profile_link_title = 'Xem trang cá nhân của bạn' %}"><i class="fa fa-address-card"></i> Hồ sơ</a>
                    </div>
                    <div class="pull-right">
                      <a href="{{ BASE_URL }}admin/logout" class="btn btn-info btn-flat"><i class="fa fa-sign-out"></i> {% lang admin_logout = 'Thoát' %}</a>
                    </div>
                  </li>
                </ul>
              </li>
              <li>
                  <a href="#" data-toggle="control-sidebar"><i class="fa fa-gears"></i></a>
              </li>
              <!-- Control Sidebar Toggle Button -->
            </ul>
        </div>
    </nav>
</header>
