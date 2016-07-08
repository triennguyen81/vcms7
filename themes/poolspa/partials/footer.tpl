<div id="footer">
    <section class="container">
        <div class="row">
            <div class="col-md-3">
                <h4>{{ LANG.t('footer_cp_name','Công ty TNHH XD – TM Hải Tâm PoolSpa Vietnam') }}</h4>
                <ul>
                    <li><span><img src="{{ PUBLIC_ASSETS_URL }}img/icon-phone-footer.png" alt=""></span>{{ LANG.t('footer_phone','08 3868 8268 – 3868 8269') }}</li>
                    <li><span><img src="{{ PUBLIC_ASSETS_URL }}img/telephone.png" alt=""></span>{{ LANG.t('footer_mobile','0913 717 127 – 0916 699 412') }}</li>
                    <li><span><img src="{{ PUBLIC_ASSETS_URL }}img/checkin.png" alt=""></span>{{ LANG.t('footer_address','Số 5, Thành Thái, P.14, Q.10, TP.HCM') }}</li>
                    <li><span><img src="{{ PUBLIC_ASSETS_URL }}img/mail.png" alt=""></span>{{ LANG.t('footer_email','info@poolspa.vn') }}</li>
                </ul>
            </div>
            <div class="col-md-6">
                <div class="menu-footer">
                    {{ MENU.render('footer') }}
                </div>
                <h4>{{ LANG.t('footer_contact_us','HÃY LIÊN HỆ VỚI CHÚNG TÔI') }}</h4>
                <p>{{ LANG.t('footer_contactus_intro','Hãy gửi mail cho chúng tôi để nhận được thông tin, chương trình nổi bật') }}</p>
                <div class="form-send-mail">
                    <form action="https://docs.google.com/a/vietsol.net/forms/d/1t6MVoU909SsbnE6kD3RGuHca2G3xPOnigtQnxZ1Km0A/formResponse" 
                    target="_self" method="POST" id="mG61Hd">
                        <div class="col-xs-6 col-md-5 form-group">
                            <input class="form-control" type="text" name="entry.298582965" jsname="L9xHkb" value="" placeholder="Họ tên">
                        </div>
                        <div class="col-xs-6 col-md-5 form-group">
                            <input type="text" name="entry.1764102296" jsname="L9xHkb" placeholder="Email.." class="form-control" >
                        </div>
                        <div class="col-xs-6 col-md-2 form-group">
                            <button type="submit" class="btn btn-default">{{ LANG.t('footer_send_email','Gửi mail') }}</button> 
                        </div>
                    </form>
                </div>
                <div class="tagline">
                    <img src="{{ PUBLIC_ASSETS_URL }}img/left.png" alt="">
                    <h5>{{ LANG.t('footer_slogan','Sáng tạo – Thiết kế - Sản xuất – Cung cấp – Lắp đặt – Vận hành') }}</h5>
                    <img src="{{ PUBLIC_ASSETS_URL }}img/right.png">
                </div>
            </div>
            <div class="col-md-3">
                <div class="social-footer">
                    <ul>
                        <li>
                            <a href="{{ LANG.t('footer_facebook','https://www.facebook.com/') }}"><i class="fa fa-facebook" aria-hidden="true"></i></a>
                        </li>
                        <li>
                            <a href="{{ LANG.t('footer_tw','https://twitter.com') }}"><i class="fa fa-twitter" aria-hidden="true"></i></a>
                        </li>
                        <li>
                            <a href="{{ LANG.t('footer_gg','https://google.com') }}"><i class="fa fa-google-plus" aria-hidden="true"></i></a>
                        </li>
                    </ul>
                </div>
                <div class="content-footer-right">
                    <div class="copyright">
                        <p><a href="http://www.vietsol.net/">Thiết kế web</a> bởi <a href="http://www.vietsol.net/gioi-thieu-cong-ty/"><span>Viet Solution</span></a></p>
                    </div>
                    <p>Copyright@2011, HAITAM TRADING & CONSTRUCTION CO.,LTD</p>
                </div>
            </div>
            
        </div>
    </section>
</div><!-- #footer -->