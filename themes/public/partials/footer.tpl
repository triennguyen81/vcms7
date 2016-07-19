<footer id="footer">
    <section class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="content-footer-left">
                    <p><span>{{ LANG.t('home_title_address',' Địa chỉ:') }}</span> {{ LANG.t('home_address',' Số Số M09, Tổ 1, Khu dân cư Gia Hòa, Khu phố 6, đường số 9, <br> Phường Phước Long B, Quận 9, TP.HCM') | raw }}</p>
                    <p><span> {{ LANG.t('home_phone_footer',' Điện thoại:') }}</span> {{ LANG.t('home_phone_number_footer',' (08)35127788') }}  -  <span>{{ LANG.t('home_title_email_footer',' Email:') }}</span> {{ LANG.t('home_email_footer',' samhoanggia@gmail.com') }}</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="content-footer-right">
                    <div class="row">
                        <p>{{ LANG.t('home_online',' Đang online:') }}<span>{{ VISITORS_ONLINE }}</span></p>
                        <p>{{ LANG.t('home_sumvisit',' Tổng truy cập:') }}<span>{{ TOTAL_VISITORS }}</span></p>
                    </div>
                    <ul class="copy-right">
                        <li>{% lang global_copyright = 'Copyright 2016 Viet Solution' %}</li>
                        <li>{% lang global_copyright2 = 'All Rights Reserved' %}</li>
                        <li><a title="Thiet ke web chuyen nghiep" target="_blank" href="http://www.vietsol.net/">Thiết kế web</a> bởi <a title="Công ty thiết kế web" target="_blank" href="http://www.vietsol.net/gioi-thieu-cong-ty-thiet-ke-web/">Viet Solution</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

</footer><!-- #footer -->