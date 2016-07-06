<footer id="footer">
    <div class="footer-top">
        <section class="container">
            <div class="row">
                <div class="col-md-6 col-sm-6">
                    <div class="form-mail">
                        <h4>Đăng ký nhận tin khuyến mãi hàng tuần từ G5 Company</h4>
                    </div>
                </div>
                <div class="col-md-6 col-sm-6">
                    <div class="form-mail">
                        <div class="form-send-mail">
                            <input type="text" placeholder="Địa chỉ email..." class="form-control-search">
                            <button type="submit" name="submit"><i class="fa fa-paper-plane" aria-hidden="true"></i></button>
                            <div class="clearfix"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <div class="footer-bot">
        <section class="container">
            <div class="content-top">
                <div class="row">
                    <div class="col-md-3">
                        <h4>VỀ G5 COMPANY</h4>
                        {{ MENU.render('footerabout', 'Menu/footer') }}
                    </div>
                    <div class="col-md-2">
                        <h4>SẢN PHẨM</h4>
                        {{ MENU.render('footerproduct', 'Menu/footer') }}
                    </div>
                    <div class="col-md-3">
                        <h4>CHÍNH SÁCH & HỖ TRỢ</h4>
                        {{ MENU.render('footerpolicy', 'Menu/footer') }}
                    </div>
                    <div class="col-md-4">
                        <h4>LIÊN HỆ</h4>
                        <ul>
                            <li><img src="{{ PUBLIC_ASSETS_URL }}img/check.png" alt="">{% lang contact_address = '47 Đường Tam Bình, Hiệp Bình Chánh, Thủ Đức, TP.HCM' %}</li>
                            <li><img src="{{ PUBLIC_ASSETS_URL }}img/phone.png" alt="">{% lang contact_mobile = '0909 263 633' %}</li>
                            <li><img src="{{ PUBLIC_ASSETS_URL }}img/mail.png" alt="">{% lang contact_email = 'lienhe.g5company@gmail.com' %}</li>
                        </ul>
                    </div>
                </div>
            </div>
            <img src="{{ PUBLIC_ASSETS_URL }}img/border-footer.png" alt="">
            <div class="content-footer">
                <div class="row">
                    <div class="col-md-10">
                        <div class="info-left">
                            {{ STRING.htmlDecode(SETTING.s('global_footer_content', '
                            <p>CÔNG TY TNHH THƯƠNG MẠI G.5</p>
                            <p>Số ĐKKD: 0313733397 - Ngày cấp lần đầu 04/04/2016</p>
                            <p>Nơi cấp: Phòng đăng ký kinh doanh - Sở kế hoạch và đầu tư TP. Hồ Chí Minh</p>
                            <p>Địa chỉ trụ sở: Số 47 Đường Tam Bình, P. Hiệp Bình Chánh, Q. Thủ Đức, TP. Hồ Chí Minh</p>')) | raw }}
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="image-right">
                            <img src="{{ PUBLIC_ASSETS_URL }}img/dk.png" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</footer><!-- #footer -->