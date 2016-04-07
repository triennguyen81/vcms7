<footer id="footer">
	<section id="ft-main"><!--ft-main-->
		<div class="container">
            <div class="row">
                <div class="col-md-3 col-sm-6">
                    <h3>Showroom Hồ Chí Minh</h3>
                    <p>
                        {{ LANG.t('home_addshowroom','313 Cộng Hòa, P.13, Q.Tân Bình, Tp.HCM') }}<br/>
                        {{ LANG.t('home_email','Email') }}: {% setting global_email = "ngocanh.vinarem@gmail.com" %}<br/>
                        {{ LANG.t('home_phone','Điện thoại') }}: {% setting global_phone = "0915 892 895 - 0916 35 3522" %}<br/>
                        {{ LANG.t('home_fax','Fax') }}: {% setting global_fax = "(08) 39 485 821" %}: <br/>
                        {{ LANG.t('home_accountbank','TK công ty') }}: {% setting global_accountbank = "0071 000 916 073" %}: <br/>
                    </p>
                </div>
                <div class="col-md-3 col-sm-6">
                     <h3>Xưởng sản xuất</h3>
                     <p>
                        {{ LANG.t('home_agencyno1','1362 Huỳnh Tấn Phát, P. Phú Mỹ, Q.7, Tp.HCM') }}<br/>
                        {{ LANG.t('home_agencyno2','Số 4 KCN Tân Bình, Tây Thạnh, Tân Phú, HCM') }}<br/> 
                    </p>
                     <h3>Phòng May Mẫu</h3>
                     <p>
                       {{ LANG.t('home_roomdemo','313 Cộng Hòa, P.13, Q.Tân Bình, Tp.HCM') }}     
                    </p>
                </div>
                <div class="col-md-3 col-sm-6">
                    <h3>Showroom Hà Nội</h3>
                    <p>
                        Số 3 - Phố Yên Lãng- Đống Đa - Hà Nội<br/>
                        ĐT: 0917 575 669
                    </p>
                </div>
                <div class="col-md-3 col-sm-6">
                    facebook
                </div>
            </div>
		</div><!-- .container-fluid -->
	</section><!-- #ft-main -->
    <section id="bottom-footer">
        <p style="color:#d9a451;font-size: 16px">{{ LANG.t('home_companyname','Công ty cổ phần sản xuất nội thất - rèm cửa Vina') }}</p>
        <a id="scrolltop" href="#top"><img src="{{PUBLIC_ASSETS_URL}}img/backtotop.png"></a>
        <div id="analytic">
            <p>Đang online: <span>100</span></p>
            <p>Tổng truy cập: <span>9999</span></p>
        </div>
        <p><a href="http://vietsol.net/">Thiết kế web</a> bởi <a href="http://www.vietsol.net/gioi-thieu-cong-ty/">Viet Solution</a></p>
    </section>	   
</footer><!-- #footer -->