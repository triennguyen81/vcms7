<aside id="header">
    <section class="container">
        <div class="header-top">
            <div class="row">
                <div class="col-md-4">
                    <section id="logo">
                        <a href="{{ BASE_URL }}" title="{% lang global_logo_title = 'Sâm hoàng gia' %}">
                            <img class="img-responsive" src="{{ PUBLIC_ASSETS_URL }}img/logo.png" alt="{% lang global_logo_alt = 'Logo' %}"/>
                        </a>
                    </section><!-- #logo -->
                </div>

                <div class="pull-right">
                    <div class="head-top-right">
                        <div class="hotline">
                            <h5> {{ LANG.t('home_hotline',' Hotline:') }}<span> {{ LANG.t('home_hotline_number',' 0913609199') }}</span></h5>
                        </div>
                        <div class="register pull-right">
                            <ul>
                            {% if userLogined %}
                                <li>
                                    <i class="fa fa-user" aria-hidden="true"></i>
                                    {% lang global_hello = 'Xin chào' %}, <strong class="text-danger">{{ userLogined.getName }}</strong>
                                </li>
                                <li>
                                    <a href="{{ BASE_URL }}user/logout" class="btn" title="{% lang global_logout = 'Thoát' %}">
                                        <i class="fa fa-sign-out" aria-hidden="true"></i> {% lang global_logout = 'Thoát' %}
                                    </a>
                                </li>
                            {% else %}
                                <li>
                                    <a class="btn" data-toggle="modal" data-target=".modal-users" data-tab="dang-ky">
                                        <i class="fa fa-unlock" aria-hidden="true"></i> {% lang global_label_register = 'Đăng ký' %}
                                    </a>
                                </li>
                                <li>
                                    <a class="btn" data-toggle="modal" data-target=".modal-users" data-tab="dang-nhap">
                                        <i class="fa fa-lock" aria-hidden="true"></i> {% lang global_label_login = 'Đăng nhập' %}
                                    </a>
                                </li>
                            {% endif %}
                            </ul>
                            {% set errorRegisterMessages = SESSION.get('error_register_messages') %}
                            {% set errorLoginMessages = SESSION.get('error_login_messages') %}
                            {% set postData = SESSION.get('post_data') %}
                            <div id="modal_users"{{ errorRegisterMessages ? ' data-show="true"' }} class="modal fade modal-users" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span><img src="{{ PUBLIC_ASSETS_URL }}img/btn-close.png" alt=""></span></button>

                                        <div class="row">
                                            <div class="col-md-8">
                                                <ul id="menu-register" role="tablist">
                                                    <li>
                                                        <a href="#dang-ky" role="tab" data-toggle="tab">{% lang global_label_register = 'Đăng ký' %}</a>
                                                    </li>
                                                    <li class="active">
                                                        <a href="#dang-nhap" role="tab" data-toggle="tab">{% lang global_label_login = 'Đăng nhập' %}</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="tab-content">
                                            <div class="tab-pane" id="dang-ky">
                                                <div class="row">
                                                    <div class="col-md-8">
                                                        <div class="main-left">
                                                        <form method="post" action="{{ BASE_URL }}user/register">
                                                            {% if errorRegisterMessages %}
                                                                <div class="alert alert-danger" role="alert">
                                                                {% for err in errorRegisterMessages %}
                                                                    <p>{{ err }}</p>
                                                                {% endfor %}
                                                                </div>
                                                            {% endif %}
                                                            <p><strong class="text-danger">*</strong> {% lang global_required = 'Thông tin bắt buộc' %}</p>
                                                            <div class="form-group">
                                                                <label class="col-sm-4 control-label">{% lang user_name = 'Họ và tên' %} <strong class="text-danger">*</strong></label>
                                                                <div class="col-sm-8">
                                                                    <input name="name" type="text" class="form-control" value="{{ postData.name }}">
                                                                </div>
                                                            </div>
                                                            <div class="form-group">
                                                                <label class="col-sm-4 control-label">{% lang global_email = 'Email' %} <strong class="text-danger">*</strong></label>
                                                                <div class="col-sm-8">
                                                                    <input name="email" type="text" class="form-control" value="{{ postData.email }}">
                                                                </div>
                                                            </div>
                                                            <div class="form-group">
                                                                <label class="col-sm-4 control-label">{% lang user_password = 'Mật khẩu' %} <strong class="text-danger">*</strong></label>
                                                                <div class="col-sm-8">
                                                                    <input name="password" type="password" class="form-control" value="">
                                                                </div>
                                                            </div>
                                                            <div class="form-group">
                                                                <label class="col-sm-4 control-label">{% lang user_confirm_password = 'Nhập lại mật khẩu' %} <strong class="text-danger">*</strong></label>
                                                                <div class="col-sm-8">
                                                                    <input name="confirm_password" type="password" class="form-control" value="">
                                                                </div>
                                                            </div>
                                                            <div class="form-group">
                                                                <label class="col-sm-4 control-label">{% lang user_birthday = 'Ngày sinh' %}</label>
                                                                <div class="col-sm-8">
                                                                    <div class="row">
                                                                        <div class="col-md-4">
                                                                            <select name="day" class="form-control">
                                                                                <option value="">-- {% lang global_day = 'Ngày' %} --</option>
                                                                                {% for i in 1..31 %}
                                                                                    <option value="{{ i }}"{{ postData.day == i ? ' selected="selected"' }}>{{ i }}</option>
                                                                                {% endfor %}
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <select name="month" class="form-control">
                                                                                <option value="">-- {% lang global_month = 'Tháng' %} --</option>
                                                                                {% for i in 1..12 %}
                                                                                    <option value="{{ i }}"{{ postData.month == i ? ' selected="selected"' }}>{{ i }}</option>
                                                                                {% endfor %}
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <select name="year" class="form-control">
                                                                                <option value="">-- {% lang global_year = 'Năm' %} --</option>
                                                                                {% for i in minBirthYear..maxBirthYear %}
                                                                                    <option value="{{ i }}"{{ postData.year == i ? ' selected="selected"' }}>{{ i }}</option>
                                                                                {% endfor %}
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group">
                                                                <label class="col-sm-4 control-label">{% lang user_gender = 'Giới tính' %}</label>
                                                                <div class="col-sm-8">
                                                                    <select name="gender" class="form-control">
                                                                        <option value="1">{% lang user_gender_male = 'Nam' %}</option>
                                                                        <option value="2"{{ postData.gender == 2 ? ' selected="selected"' }}>{% lang user_gender_female = 'Nữ' %}</option>
                                                                        <option value="3"{{ postData.gender == 3 ? ' selected="selected"' }}>{% lang user_gender_others = 'Khác' %}</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="form-group">
                                                                <label class="col-sm-4 control-label"></label>
                                                                <div class="col-sm-8">
                                                                    <button type="submit" class="btn btn-default">{% lang global_button_register = 'Đăng ký' %}</button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                        </div><!-- .main-left -->
                                                    </div><!-- .col-md-8 -->
                                                    <div class="col-md-4">
                                                        {% include 'partials/login_by.tpl' %}
                                                    </div>
                                                </div><!-- .row -->
                                            </div><!-- #dang-ky -->

                                            <div class="tab-pane active" id="dang-nhap">
                                                <div class="row">
                                                    <div class="col-md-8">
                                                        <div class="main-left">
                                                        <form method="post" action="{{ BASE_URL }}user/login">
                                                            {% if errorLoginMessages %}
                                                                <div class="alert alert-danger" role="alert">
                                                                {% for err in errorLoginMessages %}
                                                                    <p>{{ err }}</p>
                                                                {% endfor %}
                                                                </div>
                                                            {% endif %}
                                                            <p><strong class="text-danger">*</strong> {% lang global_required = 'Thông tin bắt buộc' %}</p>
                                                            <div class="form-group">
                                                                <label class="col-sm-4 control-label">{% lang user_email = 'Email' %}<strong class="text-danger">*</strong></label>
                                                                <div class="col-sm-8">
                                                                    <input name="email" type="text" class="form-control" value="{{ postData.email }}">
                                                                </div>
                                                            </div>
                                                            <div class="form-group">
                                                                <label class="col-sm-4 control-label">{% lang global_password = 'Mật khẩu' %}<strong class="text-danger">*</strong></label>
                                                                <div class="col-sm-8">
                                                                    <input name="password" type="password" class="form-control" value="">
                                                                </div>
                                                            </div>
                                                            <div class="form-group">
                                                                <div class="col-sm-4"></div>
                                                                <div class="col-sm-8 forgot-pass">
                                                                    <a href="">{% lang user_forgot_password = 'Quên mật khẩu' %}?</a>
                                                                </div>
                                                            </div>
                                                            <div class="form-group">
                                                                <label class="col-sm-4 control-label"></label>
                                                                <div class="col-sm-8">
                                                                    <button type="submit" class="btn btn-default">{% lang global_button_login = 'Đăng nhập' %}</button>
                                                                </div>
                                                            </div>
                                                        </div><!-- .main-left -->
                                                    </div><!-- .col-md-8 -->
                                                    <div class="col-md-4">
                                                        {% include 'partials/login_by.tpl' %}
                                                    </div>
                                                </div>
                                            </div><!-- #dang-nhap -->
                                        </div><!-- .tab-content -->
                                    </div><!-- .modal-content -->
                                </div><!-- .modal-dialog -->
                            </div><!-- .modal -->
                        </div><!-- .register -->
                    </div>
                    <div class="form-search">
                        <input type="text" placeholder="Tìm kiếm sản phẩm..." class="form-control-search">
                        <button type="submit" name="submit"><i class="fa fa-search"></i></button>
                    </div>
                </div>
            </div><!-- .row-0 -->
        </div>
    </section>
</aside><!-- #header -->
<div class="header-bot">
    <section class="container">
        <div class="header-menu">
            <div class="row row-0">
                <div class="col-md-11">
                    <section id="menu-page">
                        {{ MENU.render('main') }}
                    </section><!-- #menu-page -->
                </div>
                <div class="col-md-1">
                    <div class="icon-cart" id="click-icon-cart">
                            <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                            <span>(3)</span>
                        <div class="content-icon-cart">
                            <div class="title">
                                <h4>Giỏ hàng của bạn</h4>
                                <img src="{{ PUBLIC_ASSETS_URL }}img/bor-title-icon-cart.png" alt="">
                            </div>
                            <div class="list-item-icon-cart">
                                <div class="item-icon-cart">
                                    <a href=""><img src="{{ PUBLIC_ASSETS_URL }}img/img-item-icon-cart.png" alt=""></a>
                                    <div class="content-item-icon-cart">
                                        <a href="">
                                            <h5>CÁC LOẠI  Nhân Sâm Tươi</h5>
                                        </a>
                                        <h3>1 x 3 500 000 VND</h3>
                                    </div>
                                    <div class="button-remove">
                                        <button>x</button>
                                    </div>
                                </div>
                                <div class="item-icon-cart">
                                    <a href=""><img src="{{ PUBLIC_ASSETS_URL }}img/img-item-icon-cart.png" alt=""></a>
                                    <div class="content-item-icon-cart">
                                        <a href="">
                                            <h5>CÁC LOẠI  Nhân Sâm Tươi</h5>
                                        </a>
                                        <h3>1 x 3 500 000 VND</h3>
                                    </div>
                                    <div class="button-remove">
                                        <button>x</button>
                                    </div>
                                </div>
                                <div class="item-icon-cart">
                                    <a href=""><img src="{{ PUBLIC_ASSETS_URL }}img/img-item-icon-cart.png" alt=""></a>
                                    <div class="content-item-icon-cart">
                                        <a href="">
                                            <h5>CÁC LOẠI  Nhân Sâm Tươi</h5>
                                        </a>
                                        <h3>1 x 3 500 000 VND</h3>
                                    </div>
                                    <div class="button-remove">
                                        <button>x</button>
                                    </div>
                                </div>
                            </div>
                            <div class="total-icon-cart">
                                <div class="pull-left">
                                    <h4>Tổng giá</h4>
                                </div>
                                <div class="pull-right">
                                    <h3>10.500 000 VND</h3>
                                </div>
                            </div>

                            <div class="button-click-icon-cart">
                                <div class="button">
                                    <a href="">Kiểm tra</a>
                                </div>
                                <div class="button">
                                    <a href="">Mua tiếp</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

