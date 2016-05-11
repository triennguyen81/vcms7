    <footer id="footer">
        <div class="footer-top">
            <section class="container">
                <div class="row">
                    <div class="col-md-8">
                        <div class="send-mail">
                            <h5>{% lang registeremail_title='Đăng ký nhận bản tin của chúng tôi' %}</h5>
                            <div class="form-send-mail">
                                <input type="text" placeholder="{% lang registeremail_placeholder='Nhập email' %}" class="form-control-search">
                                <button type="submit" name="submit">{% lang global_sendtitle='Gửi' %} <i class="fa fa-angle-right"></i></button>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="social-footer">
                            {% set facebook = SETTING.s('link_facebook','linkfacebook') %}
                            {% set twitter = SETTING.s('link_twitter','linktwitter') %}
                            {% set youtube = SETTING.s('link_youtube','linkyoutube') %}
                            {% set googleplus = SETTING.s('link_google_plus','googleplus') %}
                            <p>{% lang link_title='Liên kết mạng xã hội' %}</p>
                            <ul class="social">
                                <li>
                                    <a href="{{ facebook }}"><i class="fa fa-facebook"></i></a>
                                </li>
                                <li>
                                    <a href="{{ twitter }}"><i class="fa fa-twitter"></i></a>
                                </li>
                                <li>
                                    <a href="{{ youtube }}"><i class="fa fa-youtube"></i></a>
                                </li>
                                <li>
                                    <a href="{{ googleplus }}"><i class="fa fa-google-plus"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>
        </div><!--end footer-top-->

        <div class="main-footer">
            <section class="container">
                <div class="row">
                    <div class="col-md-4">
                        <div class="logo-footer">
                            <a href=""><img src="{{ PUBLIC_ASSETS_URL }}img/logo.png" alt=""></a>
                        </div>
                        <div class="address-company">
                            <p><span>{% lang global_titleaddress='Địa chỉ' %} :</span> {% lang global_address='Số 97 Hàng Bông - Quận Hoàn Kiếm, Hà Nội' %}</p>
                            <div class="telephone">
                                <p class="pull-left"><span>{% lang global_titlephone='Tel' %}:</span> {% lang global_phone='084 43 9288444' %} </p>
                                <p><span>{% lang global_titlefax='Fax' %}:</span> {% lang global_fax='084 43 82899566' %} </p>
                            </div>
                            <p><span>{% lang global_titleemail='Email' %}:</span> {% lang global_email='info@kinhmat.com.vn' %}</p>
                            <p><span>{% lang global_titlewebsite='Website' %}:</span> {% lang global_website='kinhmat.com.vn' %}</p>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="detail-footer">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="main-detail">
                                        <h4>{% lang global_supportcustomer='Hỗ Trợ Khách Hàng' %}</h4>
                                        <ul>
                                            <li><a href="">Liên hệ và góp ý</a></li>
                                            <li><a href="">Hướng dẫn mua hàng online</a></li>
                                            <li><a href="">Bảo mật thông tin</a></li>
                                            <li><a href="">Hướng dẫn thanh toán</a></li>
                                            <li><a href="">Chất lượng phục vụ</a></li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="main-detail">
                                        <h4>{% lang global_payment='CÁCH THỨC THANH TOÁN' %}</h4>
                                        <ul>
                                            <li><a href="">Hướng dẫn thanh toán</a></li>
                                            <li><a href="">Quy định đổi trả - hoàn tiền</a></li>
                                            <li><a href="">Tài khoản giao dịch</a></li>
                                            <li><a href="">Quy định thảo luận</a></li>
                                            <li><a href="">Hướng dẫn mua hàng</a></li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="main-detail">
                                        <h4>{% lang global_delivery='Đổi trả hàng' %}</h4>
                                        <ul>
                                            <li><a href="">Hướng dẫn đổi trả hàng</a></li>
                                            <li><a href="">Quy trình đổi hàng</a></li>
                                        </ul>
                                        <h4>{% lang global_paypal='THANH TOÁN BẰNG THẺ VISA' %}</h4>
                                        <ul class="list-pay">
                                            <li><a href=""><img src="{{ PUBLIC_ASSETS_URL }}img/paycard1.png" alt=""></a></li>
                                            <li><a href=""><img src="{{ PUBLIC_ASSETS_URL }}img/paycard2.png" alt=""></a></li>
                                            <li><a href=""><img src="{{ PUBLIC_ASSETS_URL }}img/paycard3.png" alt=""></a></li>
                                            <li><a href=""><img src="{{ PUBLIC_ASSETS_URL }}img/paycard4.png" alt=""></a></li>
                                            <li><a href=""><img src="{{ PUBLIC_ASSETS_URL }}img/paycard5.png" alt=""></a></li>
                                            <li><a href=""><img src="{{ PUBLIC_ASSETS_URL }}img/paycard6.png" alt=""></a></li>
                                            <li><a href=""><img src="{{ PUBLIC_ASSETS_URL }}img/paycard7.png" alt=""></a></li>
                                            <li><a href=""><img src="{{ PUBLIC_ASSETS_URL }}img/paycard8.png" alt=""></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="copyright">
                    <p>Copyright © 2015 Kinhmat. All rights reserved.</p>
                </div>
            </section>
        </div>
        
    </footer><!-- #footer -->