<div class="header">
    <div class="header-top">
        <div class="container">
            <div class="col-sm-4 world">
                <ul >
                    <li>
                        <select class="in-drop">
                            <option>English</option>
                            <option>Japanese</option>
                            <option>French</option>
                        </select>
                    </li>
                    <li>
                        <select class="in-drop1">
                            <option>Dollar</option>
                            <option>Euro</option>
                            <option>Yen</option>
                        </select>
                    </li>
                </ul>
            </div><!-- .world -->

            <div class="col-sm-4 logo">
            {% if SETTING.s('global_image_logo', 0) %}
                <a href="{{ BASE_URL }}" title="{% lang global_logo_title = 'VCMS public theme' %}">
                    <img src="{{ SETTING.s('global_image_logo') }}" alt="{% lang global_logo_alt = 'Logo' %}"/>
                </a>
            {% endif %}
            </div><!-- .logo -->

            <div class="col-sm-4 header-left">
                <div class="log">
                {% if userLogined %}
                    <a href="{{ BASE_URL }}user" title="{% lang user_account_management = 'Quản lý tài khoản thành viên' %}">
                        <i class="fa fa-user" aria-hidden="true"></i>
                        {% lang global_hello = 'Xin chào' %}, <strong class="text-danger">{{ userLogined.getName }}</strong>
                    </a>
                    <span>|</span>
                    <a href="{{ BASE_URL }}user/logout" class="btn" title="{% lang global_logout = 'Thoát' %}">
                        <i class="fa fa-sign-out" aria-hidden="true"></i> {% lang global_logout = 'Thoát' %}
                    </a>
                {% else %}
                    <a href="{{ BASE_URL }}user/login" title="{% lang global_label_login = 'Đăng nhập' %}">{% lang global_label_login = 'Đăng nhập' %}</a>
                    <span>|</span>
                    <a href="{{ BASE_URL }}user/register" title="{% lang global_label_register = 'Đăng ký' %}">{% lang global_label_register = 'Đăng ký' %}</a>
                {% endif %}
                </div>
                <div class="cart box_1">
                    <h3>
                        <span id="count-cart" class="badge">{{ CART | length }}</span>
                        <img src="{{ PUBLIC_ASSETS_URL }}img/cart.png" alt="{% lang cart_title = 'Giỏ hàng' %}"/>
                    </h3>
                    <p>
                        <a href="{{ BASE_URL }}cart" title="{% lang cart_view_list = 'Xem giỏ hàng' %}">
                            {% lang cart_view_list = 'Xem giỏ hàng' %}
                        </a>
                    </p>
                </div>
                <div class="clearfix"></div>
            </div><!-- .header-left -->
            <div class="clearfix"></div>
        </div><!-- .container -->
    </div><!-- .header-top -->

    <div class="container">
        <div class="head-top">
            <div class="col-sm-2 number">
                <span><i class="glyphicon glyphicon-phone"></i>085 596 234</span>
            </div>

            <div class="col-sm-8 h_menu4">
                {{ MENU.render('main') }}
            </div>
            <div class="col-sm-2 search">
                <a class="play-icon popup-with-zoom-anim" href="#small-dialog">
                    <i class="glyphicon glyphicon-search"></i>
                </a>
            </div><!-- .search -->

            <div class="clearfix"></div>

            <div id="small-dialog" class="mfp-hide">
                <div class="search-top">
                    <h3>{% lang product_search_title = 'Tìm sản phẩm' %}</h3>
                    <form class="form-search" method="post" action="{{ BASE_URL }}product/search">
                        <div class="login">
                            <input type="submit" value="" title="{% lang product_search_title = 'Tìm sản phẩm' %}">
                            <input name="kw" type="text" value="{{ productSearchKeyword }}">
                        </div>
                        <p>{% lang global_product_search_keyword = 'điện thoại, laptop, iphone, ...' %}</p>
                    </form>
                </div>
            </div><!-- #small-dialog -->
        </div><!-- .head-top -->
    </div><!-- .container -->
</div><!-- .header -->