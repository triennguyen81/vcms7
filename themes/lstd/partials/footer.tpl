<footer id="footer">
    <section id="ft-content">
        <div class="container">
            <div class="col-md-12 col-lg-10 wrapper">
                <div class="row content-wrap">
                    <div class="hidden-xs col-md-3 col-sm-3 wrap-ft-item wrap-ft-info">
                        <div id="ft-info">
                            <a class="logo" href="/"><img class="img-responsive" src="{{ PUBLIC_ASSETS_URL }}img/logo.png" alt=""/></a>
                        </div><!-- #ft-info -->
                    </div><!-- .wrap-ft-item -->
                    <div id="ft-menu" class="col-md-9 col-sm-9">
                        <div class="content-wrap">
                            {{ MENU.render('footermenu') }}
                        </div>
                    </div>
                </div><!-- .row -->
            </div>
        </div><!-- .container -->
    </section><!-- #ft-content -->
    <section id="copyright">
        <div class="container">
            <div class="col-md-12 col-lg-10 wrapper">
                <div class="row ">
                    <div class="col-sm-8">
                        <p><strong>{% lang global_company_name = "CÔNG TY LUẬT THE LIGHT" %}</strong><br>
{% lang global_company_address = "Trụ sở tầng 8 Tòa nhà CTM &nbsp;số 299 Đường Cầu Giấy, Phường Dịch Vọng, Quận Cầu Giấy, Hà Nội" %}<br>
{% lang global_company_phone = "Điện thoại: (+84-4) 6328 6666; (+84-4) 6682 6868" %}<br>
Hotline: 0969961188 - <a href="<?php echo get_permalink(50);?>">Luật sư Minh</a>; &nbsp;0932831188 - <a href="<?php echo get_permalink(59);?>">Luật sư Quang</a><br>
<strong><span style="color:#0000FF;"><span style="line-height: 20.7999992370605px;">Tổng đài tư vấn 24/7: 19000069</span></span></strong></p>
                    </div>
                    <div class="col-sm-4">
                        <div class="social pull-right">
                            <a target="_blank" href=""><i class="fa fa-facebook"></i></a>
                            <a target="_blank" href=""><i class="fa fa-twitter"></i></a>
                            <a target="_blank" href=""><i class="fa fa-google-plus"></i></a>
                        </div><!-- .social -->
                    </div>
                </div><!-- .row -->
            </div>
        </div><!-- .container -->
    </section><!-- #wrap-copyright -->
</footer><!-- #footer -->
