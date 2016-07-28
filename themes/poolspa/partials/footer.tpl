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
                    <form action="{{ BASE_URL }}email" method="POST">
                        <div class="col-xs-6 col-md-5 form-group">
                            <input required class="form-control" type="text" name="emails_title" id="titlename" placeholder="Họ tên">
                        </div>
                        <div class="col-xs-6 col-md-5 form-group">
                            <input required type="email" name="emails_email" placeholder="Email.." id="emailemail" class="form-control" >
                        </div>
                        <div class="col-xs-6 col-md-2 form-group">
                            <button type="button" class="btn btn-default" id="cap_bt" data-toggle="modal" data-target="#myModal">{{ LANG.t('footer_send_email','Gửi mail') }}</button>

                        </div>
                         <!-- Modal -->
                          <div class="modal fade" id="myModal" role="dialog">
                            <div class="modal-dialog">
                              <!-- Modal content-->
                              <div class="modal-content">
                                <div class="modal-header">
                                  <button type="button" class="close" data-dismiss="modal">&times;</button>
                                  <h4 class="modal-title">{{ LANG.t('footer_email_captcha','Nhập mã bảo vệ') }}</h4>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-5" id='img-cap-email'>
                                        </div>
                                        <div class="col-md-7">
                                            <input type="text" placeholder="{{ LANG.t('footer_email_place_captcha','Mã bảo vệ') }}" name="captchae" class="form-control">
                                            <button style="margin-top: 5px;" type="submit" id="modal-cap" class="btn btn-default">{{ LANG.t('footer_send_email','Gửi mail') }}</button>
                                        </div>
                                    </div>
                                </div>

                              </div>
                            </div>
                          </div>
                        <!--end modal-->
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
                    <p>Copyright @ 2011, HAITAM TRADING & CONSTRUCTION CO.,LTD</p>
                </div>
            </div>

        </div>
    </section>
</div><!-- #footer -->

<script src="{{ PUBLIC_ASSETS_URL }}js/vendor/jquery-1.11.2.min.js"></script>
<script type="text/javascript">
    $("#cap_bt").click(function(){
        if($('#titlename').val()==''){
            alert('{{ LANG.t('footer_none_name','Bạn chưa nhập tên!') }}');
            return false;
        }
        if($('#emailemail').val()==''){
            alert('{{ LANG.t('footer_none_email','Bạn chưa nhập email!') }}');
            return false;
        }


        $.get("{{ BASE_URL }}email/captcha", function(data, status){
            $("#img-cap-email").html(data);
            // alert("Data: " + data + "\nStatus: " + status);
        });
    });
</script>
