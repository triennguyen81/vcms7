
<aside id="header">
    <div class="main-header-top" id="max-menu-page">
        <section class="container">
            <ul class="lv1 menu-top">
                <li><a href="{{ BASE_URL }}gioi-thieu">Giới thiệu</a></li>
                <li><a href="{{ BASE_URL }}tin-tuc">Tin tức</a>
                    <ul class="lv2"> 
                        {% for cateNews in listCateNews %}
                        <li><a href="{{ cateNews.getItemSlug }}">{{ cateNews.getTitle }}</a></li>
                        {% endfor %}

                    </ul> <!-- .lv2 -->
                </li>
                <li><a href="{{ BASE_URL }}tuyen-dung">Tuyển dụng</a></li>
                <li><a href="{{ BASE_URL }}contact">Liên hệ</a></li>
                <li id="button-show">Đăng ký<p>Tài khoản và đơn hàng</p>
                    <div class="main-popup">
                        <div class="main-top">
                            <div class="login">
                                <a class="btn" data-toggle="modal" data-target=".bs-example-modal-sm"><img src="{{ PUBLIC_ASSETS_URL }}img/icon-login.png">Đăng nhập</a>
                            </div>
                            <div class="login">
                                <a href="?p=orther-confirm"><img src="{{ PUBLIC_ASSETS_URL }}img/icon-fb.png" alt="">Đăng nhập bằng Facebook</a>
                            </div>
                            <div class="login">
                                <a class="btn" data-toggle="modal" data-target=".bs-example-modal-am"><img src="{{ PUBLIC_ASSETS_URL }}img/icon-user.png" alt="">Tạo tài khoản</a>
                            </div>
                        </div>
                        <div class="main-bot">
                            <a href="?p=orther-confirm"><img src="{{ PUBLIC_ASSETS_URL }}img/icon-check.png" alt="">Kiểm tra đơn hàng</a>
                        </div>
                    </div>
                </li>
                <div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
                     <div class="modal-dialog modal-sm">
                        <div class="modal-content">
                            <div class="main-popup-login">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    <img src="img/icon-register.png" alt="">
                                    <div class="content">
                                        <h5>Đăng nhập</h5>
                                        <p>Bạn chưa có tài khoản? <a href="">Đăng ký</a></p>
                                    </div>
                                </div>
                                <div class="modal-body">
                                    <input type="text" placeholder="Nhập Email" class="form-control-search">
                                    <input type="text" placeholder="Nhập mật khẩu" class="form-control-search">
                                    <p>Quên mật khẩu? Nhấn vào <a href="">đây</a></p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-default">Đăng nhập</button>
                                    <!-- <button type="button" class="btn btn-primary">Đăng nhập bằng Facebook</button> -->
                                    <a href=""><i class="fa fa-facebook" aria-hidden="true"></i> <p>Đăng nhập bằng Facebook</p></a>
                                </div>
                            </div>
                        </div>
                     </div>
                </div>

                <div class="modal fade bs-example-modal-am" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
                     <div class="modal-dialog modal-">
                        <div class="modal-content">
                            <div class="main-popup-register">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    <img src="{{ PUBLIC_ASSETS_URL }}img/icon-register.png" alt="">
                                    <div class="content">
                                        <h5>Đăng nhập</h5>
                                        <p>Bạn có tài khoản? <a href="">Đăng nhập</a></p>
                                    </div>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">{% lang register_titleemail='Email' %}:</label>
                                                <div class="col-sm-8">
                                                  <input type="text" class="form-control" placeholder="{% lang register_placeholderemail='Nhập Email' %}">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">{% lang register_titlepass='Mật khẩu' %}:</label>
                                                <div class="col-sm-8">
                                                  <input type="text" class="form-control" placeholder="{% lang register_placeholderpass='Nhập mật khẩu' %}">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">
                                                    <input type="checkbox" name="my-checkbox" checked class="option-sex">
                                                </label>
                                                <div class="col-sm-8">
                                                  <input type="text" class="form-control" placeholder="{% lang register_placeholderfullname='Nhập họ tên' %}">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"></label>
                                                <div class="col-sm-8">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <select class="form-control" name="year" id="year">
                                                            {% set fromYear= SETTING.s('register_from_year','1920') %}
                                                            {% set toYear= SETTING.s('register_to_year','2012') %}
                                                                <option>{% lang register_titleyear='Năm' %}</option>
                                                                {% for i in fromYear..toYear %}
                                                                    <option value="{{ i }}">{{ i }}</option>
                                                                {% endfor %}
                                                                
                                                            </select>
                                                        </div>
                                                        <div class="col-md-4" id="div-month">
                                                            <select class="form-control" name="month" id="month" disabled="disabled">
                                                                <option>{% lang register_titlemonth='Tháng' %}</option>
                                                                {% for i in 1..12 %}
                                                                    <option value="{{ i }}">{{ i }}</option>
                                                                {% endfor %}
                                                            </select>
                                                        </div>
                                                        <div class="col-md-4" id="div-day">
                                                            <select class="form-control" name="day" id="day" disabled="disabled">
                                                                <option>{% lang register_titleday='Ngày' %}</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"></label>
                                                <div class="col-sm-8">
                                                    <input class="checkbox-change-pass" type="checkbox" id="checkboxSuccess" value="option1">
                                                    <p>{% lang register_event='Nhập các thông tin và chương trình khuyến mãi' %}</p>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"></label>
                                                <div class="col-sm-8">
                                                    <button type="submit" class="btn btn-default">{% lang register_registerbt='Đăng ký' %}</button>
                                                    <p>Tôi đồng ý với các <a href="">điều khoản sử dụng của Kinhmat.</a></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 login-social">
                                            <p>{% lang register_logintitle='Đăng nhập vào Kinhmat bằng tài khoản mạng xã hội' %}</p>
                                            <a href=""><i class="fa fa-facebook" aria-hidden="true"></i> <p>{% lang register_loginfacebook='Đăng nhập bằng Facebook' %}</p></a>
                                            <a href=""><i class="fa fa-google-plus"></i> <p>{% lang register_logingoogle='Đăng nhập bằng Google' %}</p></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                     </div>
                </div>
            </ul>
        </section>
    </div>
    <section class="container">
        <div class="header-top">
            <div class="row row-0">
                <div class="col-md-5">
                    <section id="logo">
                        <a href="?p=home"><img class="img-responsive" src="{{ PUBLIC_ASSETS_URL }}img/logo.png" alt=""/></a>
                    </section><!-- #logo -->
                </div>

                <div class="col-md-7 wrap-balance wrap-menu-page">
                    <div class="form-search">
                        <input type="text" placeholder="{% lang global_placeholder='Tìm kiếm sản phẩm' %}..." class="form-control-search">
                        <button type="submit" name="submit"><i class="fa fa-search"></i></button>
                    </div>
                    <div class="contact-header">
                        <img src="{{ PUBLIC_ASSETS_URL }}img/icon-phone-home.png" alt="">
                        <div class="phone-contact-top">
                            <h4>{% lang global_contact='Liên hệ' %}</h4>
                            <h4>{% lang global_phone='0838 098 812' %}</h4>
                        </div>
                    </div>
                    <div class="icon-cart">
                        <a href="">
                            <img src="{{ PUBLIC_ASSETS_URL }}img/icon-cart.png" alt="">
                            <span>0</span>
                        </a>
                    </div>
                </div>  
                    <section id="menu-page">
                        {% include 'Menu/menu.tpl' %}
                    </section><!-- #menu-page -->
                </div><!-- .wrap-menu-page -->
            </div><!-- .row-0 -->
        </div>  
    </section>  
</aside><!-- #header -->
