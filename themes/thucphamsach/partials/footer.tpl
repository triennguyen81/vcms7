<footer id="footer">
        <div class="footer-top">
            <section class="container">
                <div class="row">
                    <div class="col-md-4">
                        <div class="contact-footer">
                            <h4>Liên hệ</h4>
                            <div class="address">
                                <p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-home.png" alt="">{{ LANG.t('home_address',' 141-143-145-147 Chợ Lớn, Phường 11, Quận 6, TP.HCM') }} </p>
                                <p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-phone-ft.png" alt="">{{ LANG.t('home_phone',' (08) 3755.8849 - 3755.8850 ') }}</p>
                                <p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-mail.png" alt="">{{ LANG.t('home_email',' vietasia.edu@gmail.com') }} </p>
                            </div>
                        </div>
                    </div>
                    <div class="info-statistic info-statistic-mobile">
                        <p><a title="Thiết kế web chuyên nghiệp" href="http://vietsol.net/" target="_blank">Thiết kế</a> bởi <a title="Công ty thiết kế web" href="http://www.vietsol.net/gioi-thieu-cong-ty/" target="_blank"><span>Viet Solution</span></a></p>
                    </div>

                    <div class="col-md-3">
                        <div class="policy">
                            <h4>{{ LANG.t('home_help',' QUY ĐỊNH & CHÍNH SÁCH') }}</h4>
                            <ul class="list-policy">
                            {% for articleHelp in articleHelp %}
                                <li>
                                    <a href="{{ articleHelp.getItemSlug }}">{{ articleHelp.getTitle }}</a>
                                </li>
                            {% endfor %}
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="info">
                            <h4>{{ LANG.t('home_info',' Thông tin') }}</h4>
                            <ul class="list-info list-policy">
                                {% for articleInfo in articleInfo %}
                                    <li>
                                        <a href="{{ articleInfo.getItemSlug }}">{{ articleInfo.getTitle }}</a>
                                    </li>
                                {% endfor %}
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-statistic">
                            <p>{{ LANG.t('home_online',' Đang online:') }} <span>{{ VISITORS_ONLINE }}</span></p>
                            <p>{{ LANG.t('home_sumvisit',' Tổng truy cập:') }}<span>{{ TOTAL_VISITORS }}</span></p>
                            <p><a title="Thiết kế web chuyên nghiệp" href="http://vietsol.net/" target="_blank">Thiết kế</a> bởi <a title="Công ty thiết kế web" href="http://www.vietsol.net/gioi-thieu-cong-ty/" target="_blank"><span>Viet Solution</span></a></p>
                            <select class="form-control" id="footer">
                                <option>--Chọn website--</option>
                                <option value="www.google.com">website 1</option>
                                <option value="http://vnexpress.net">website 2</option>
                                <option>website 3</option>
                                <option>website 4</option>
                            </select>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <div class="copy-right">
            <section class="container">
                <p>Copyright 2016 THUC PHAMSACH POWERED  AND HAINTHEME</p>
            </section>
        </div><!-- .container-fluid -->
    </footer><!-- #footer -->