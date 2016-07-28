{% extends 'layout.tpl' %}

{% block custom_css %}

{% endblock custom_css %}

{% block body %}

<div id="main" role="main">
    <div class="banner-slider img-banner">
        <img src="{{ PUBLIC_ASSETS_URL }}img/bk-about.jpg" alt="">
    </div>
    <!--end banner slider-->

    <!--breadrumd-->
    <section class="container">
        {% include 'partials/breadcrumb.tpl' %}

        <div class="content-about">
            <div class="title">
                <h3>{{ LANG.t('product_info_acc_table', 'BẢNG THÔNG TIN KHÁCH HÀNG') }}</h3>
                <img src="{{ PUBLIC_ASSETS_URL }}img/border-bot-title.png" alt="">
            </div>
            <script type="text/javascript">var submitted=false;</script>
            <iframe name="hidden_iframe" id="hidden_iframe"
                style="display:none;" onload="if(submitted)
                {window.location='{{ BASE_URL }}product/thankyou';}">                
            </iframe>
            <form action="https://docs.google.com/forms/d/1qn4untvt3bJezLQgEj8cbt5x5KyPjyaG9axwdh8RjHk/formResponse" method="post"
            target="hidden_iframe" onsubmit="submitted=true;">
            <!--<form action="https://docs.google.com/forms/d/1qn4untvt3bJezLQgEj8cbt5x5KyPjyaG9axwdh8RjHk/formResponse" method="POST" enctype="multipart/form-data">-->
                <div class="info-customer">
                    <div class="title">
                        <h4>{{ LANG.t('product_info_acc','Thông tin khách hàng') }}</h4>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="col-sm-6 col-md-4">
                                    <p>{{ LANG.t('product_price_name','Họ & Tên KH *') }}</p>
                                </div>
                                <div class="col-sm-6 col-md-8">
                                    <input class='form-control' required type="text" name="entry.1442658355" jsname="L9xHkb">   
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-sm-6 col-md-4">
                                    <p>{{ LANG.t('product_price_phone','Điện thoại *') }}</p>
                                </div>
                                <div class="col-sm-6 col-md-8">
                                    <input class='form-control' required type="text" name="entry.1801585308" jsname="L9xHkb">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="col-sm-6 col-md-4">
                                    <p>{{ LANG.t('product_price_addr','Địa chỉ công trình *') }}</p>
                                </div>
                                <div class="col-sm-6 col-md-8">
                                    <input class='form-control' required type="text" name="entry.1714874216" jsname="L9xHkb">
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-sm-6 col-md-4">
                                    <p>{{ LANG.t('product_price_email','Email *') }}</p>
                                </div>
                                <div class="col-sm-6 col-md-8">
                                    <input class='form-control' required type="text" name="entry.248726867" jsname="L9xHkb">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--info customer-->

                <div class="object info-customer">
                    <div class="title">
                        <h4>{{ LANG.t('product_price_tieuchi','Bảng thông tin tiêu chí') }}</h4>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group" id="loaihoboi">
                                <div class="col-md-12 col-ms-6">
                                    <p>{{ LANG.t('product_price_loaihoboi','Quý khách muốn xây hồ bơi loại nào?') }}</p>
                                </div>
                                <div class="col-sm-12 col-md-4">
                                    <div class="checkbox" >
                                        <label>
                                          <input type="checkbox" name='loaihoboi'> 
                                          <input type="hidden" name="entry.665218881" jsname="ekGZBc"> 
                                          <span>{{ LANG.t('product_price_swinspa','Hồ bơi Swim Spa') }}</span>
                                        </label>
                                      </div>

                                </div>
                                <div class="col-sm-12 col-md-4">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name='loaihoboi'> 
                                            <input type="hidden" name="entry.665218881" jsname="ekGZBc"> 
                                            <span>{{ LANG.t('product_price_betong','Hồ bơi bê tông') }}</span>
                                        </label>
                                      </div>
                                </div>
                                <div class="col-sm-12 col-md-4">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name='loaihoboi'> 
                                            <input type="hidden" name="entry.665218881" jsname="ekGZBc"> 
                                            <span>{{ LANG.t('product_price_lapghep','Hồ bơi lắp ghép PPP') }}</span>  
                                        </label>
                                      </div>
                                </div>
                                <div class="col-sm-12 col-md-4">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name='loaihoboi'> 
                                            <input type="hidden" name="entry.665218881" jsname="ekGZBc"> 
                                            <span>{{ LANG.t('product_price_coposite','Hồ bơi Coposite') }}</span> 
                                        </label>
                                      </div>
                                </div>
                                <div class="col-sm-12 col-md-4 diff">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name='loaihoboi'>
                                          <input type="hidden" name="entry.665218881" jsname="ekGZBc" value="">
                                          <span>{{ LANG.t('product_price_other','Khác') }}</span>
                                          <input class='form-control' type="text" name="entry.665218881.other_option_response" jsname="MfYA1e">
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="col-sm-6 col-md-12" id="odau">
                                    <p>{{ LANG.t('product_price_odau','Quý khách muốn xây hồ ở đâu?') }}</p>
                                </div>
                               <div class="col-sm-12 col-md-4">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="odau">
                                          <input type="hidden" name="entry.1359262026" jsname="ekGZBc">
                                          <span>{{ LANG.t('product_price_home',' Nhà riêng') }}</span>
                                        </label>
                                      </div>
                                </div>
                                <div class="col-sm-12 col-md-4">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="odau">
                                          <input type="hidden" name="entry.1359262026" jsname="ekGZBc">
                                          <span> {{ LANG.t('product_price_Resort','Resort') }}</span>
                                        </label>
                                      </div>
                                </div>
                                <div class="col-sm-12 col-md-4">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="odau">
                                          <input type="hidden" name="entry.1359262026" jsname="ekGZBc">
                                          <span>{{ LANG.t('product_price_khachsan',' Khách sạ̣n') }}</span>
                                        </label>
                                      </div>
                                </div>
                                <div class="col-sm-12 col-md-4">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="odau">
                                          <input type="hidden" name="entry.1359262026" jsname="ekGZBc">
                                          <span> {{ LANG.t('product_price_hoCoposite','Hồ bơi Coposite') }}</span>
                                        </label>
                                      </div>
                                </div>
                                <div class="col-sm-12 col-md-4 diff">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="odau">
                                          <input type="hidden" name="entry.1359262026" jsname="ekGZBc"> <span>{{ LANG.t('product_price_other','Khác') }}</span>
                                          <input class='form-control' type="text" name="entry.1359262026.other_option_response" jsname="MfYA1e">
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group" id="vitri">
                                <div class="col-sm-6 col-md-12">
                                    <p>{{ LANG.t('product_price_vitri','Quý khách muốn đặt hồ bơi ở vị trí nào?') }}</p>
                                </div>
                                <div class="col-sm-12 col-md-4">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="vitri">
                                          <input type="hidden" name="entry.1475494402" jsname="ekGZBc">
                                          <span>{{ LANG.t('product_price_sanvuon',' Trong sân vườn') }}</span>
                                        </label>
                                      </div>
                                </div>
                                <div class="col-sm-12 col-md-4">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="vitri">
                                            <input type="hidden" name="entry.1475494402" jsname="ekGZBc">
                                            <span>{{ LANG.t('product_price_bancong',' Ban công') }}</span>
                                        </label>
                                      </div>
                                </div>
                                <div class="col-sm-12 col-md-4">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="vitri">
                                          <input type="hidden" name="entry.1475494402" jsname="ekGZBc"> 
                                          <span>{{ LANG.t('product_price_santhuong','Sân thượng') }}</span>
                                        </label>
                                      </div>
                                </div>
                                <div class="col-sm-12 col-md-4">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="vitri">
                                          <input type="hidden" name="entry.1475494402" jsname="ekGZBc"> 
                                          <span>{{ LANG.t('product_price_trongnha','Trong nhà') }}</span>
                                        </label>
                                      </div>
                                </div> 
                                <div class="col-sm-12 col-md-4">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="vitri">
                                          <input type="hidden" name="entry.1475494402" jsname="ekGZBc"> 
                                          <span>{{ LANG.t('product_price_tangham','Tầng hầm') }}</span>
                                        </label>
                                      </div>
                                </div>
                            </div>

                            <div class="form-group" id="hinhdang">
                                <div class="col-sm-6 col-md-12">
                                    <p>{{ LANG.t('product_price_hinhdang','Quý khách muốn hình dáng hồ bơi thế nào?') }}</p>
                                </div>
                                <div class="col-sm-12 col-md-4">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="hinhdang">
                                          <input type="hidden" name="entry.1324258148" jsname="ekGZBc"> 
                                          <span>{{ LANG.t('product_price_vuong','Vuông') }}</span>
                                        </label>
                                      </div>
                                </div>
                                <div class="col-sm-12 col-md-4">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="hinhdang">
                                          <input type="hidden" name="entry.1324258148" jsname="ekGZBc"> 
                                          <span>{{ LANG.t('product_price_tron','Tròn') }}</span>
                                        </label>
                                      </div>
                                </div>
                                <div class="col-sm-12 col-md-4">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="hinhdang">
                                          <input type="hidden" name="entry.1324258148" jsname="ekGZBc"> 
                                          <span>{{ LANG.t('product_price_free','Tự do') }}</span>
                                      </div>
                                </div>
                                <div class="col-sm-12 col-md-4">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="hinhdang">
                                          <input type="hidden" name="entry.1324258148" jsname="ekGZBc"> 
                                          <span>{{ LANG.t('product_price_chunhat','Chữ nhật') }}</span>
                                        </label>
                                      </div>
                                </div> 
                                <div class="col-sm-12 col-md-4">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="hinhdang">
                                          <input type="hidden" name="entry.1324258148" jsname="ekGZBc"> 
                                          <span>{{ LANG.t('product_price_ovan','Ovan') }}</span>
                                        </label>
                                      </div>
                                </div>
                                <div class="col-md-4 diff">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="hinhdang">
                                          <input type="hidden" name="entry.1324258148" jsname="ekGZBc"> 
                                          <span>{{ LANG.t('product_price_other','Khác') }}</span>
                                          <input class='form-control' type="text" name="entry.1324258148.other_option_response" jsname="MfYA1e">
                                        </label>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-ms-6 col-md-4">
                            <p>{{ LANG.t('product_price_kichthuoc','Quý khách muốn kích cỡ hồ bơi bao nhiêu? ') }}</p>
                        </div>
                        <div class="col-ms-6 col-md-8">
                            <div class="col-ms-6 col-md-4">
                                <div class="col-md-3">
                                    <p>{{ LANG.t('product_price_rong','Rộng') }}</p>
                                </div>
                                <div class="col-md-7">
                                    <input class='form-control' required type="text" name="entry.48932974" jsname="L9xHkb">
                                </div>
                                <div class="col-md-2">
                                    <p>m</p>
                                </div>
                            </div>
                            <div class="col-ms-6 col-md-4">
                                 <div class="col-md-3">
                                    <p>{{ LANG.t('product_price_dai','Dài') }}</p>
                                </div>
                                <div class="col-md-7">
                                    <input class='form-control' required type="text" name="entry.967755139" jsname="L9xHkb">
                                </div>
                                <div class="col-md-2">
                                    <p>m</p>
                                </div>
                            </div>
                            <div class="col-ms-6 col-md-4">
                                 <div class="col-md-3">
                                    <p>{{ LANG.t('product_price_sau','Sâu') }}</p>
                                </div>
                                <div class="col-md-7">
                                    <input class='form-control' required type="text" name="entry.643081386" jsname="L9xHkb">
                                </div>
                                <div class="col-md-2">
                                    <p>m</p>
                                </div>
                            </div>
                        </div>
                        
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group" id="hoanthanh">
                                <div class="col-sm-6 col-md-12">
                                    <p>{{ LANG.t('product_price_hoanthanh','Quý khách muốn hoàn thành hồ bơi vào khi nào?') }}</p>
                                </div>
                                <div class="col-sm-12 col-md-4">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="hoanthanh">
                                          <input type="hidden" name="entry.1995235637" jsname="ekGZBc"> 
                                          <span>{{ LANG.t('product_price_10day','10 ngày') }}</span>
                                        </label>
                                      </div>
                                </div>
                                <div class="col-sm-12 col-md-4">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="hoanthanh">
                                          <input type="hidden" name="entry.1995235637" jsname="ekGZBc"> 
                                          <span>{{ LANG.t('product_price_1month','1 tháng') }}</span>
                                        </label>
                                      </div>
                                </div>
                                <div class="col-sm-12 col-md-4">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="hoanthanh">
                                          <input type="hidden" name="entry.1995235637" jsname="ekGZBc"> 
                                          <span>{{ LANG.t('product_price_2month','2 tháng') }}</span>
                                      </div>
                                </div>
                                <div class="col-md-4 diff">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="hoanthanh">
                                          <input type="hidden" name="entry.1995235637" jsname="ekGZBc"> 
                                          <span>{{ LANG.t('product_price_other','khác') }}</span>
                                        <input class='form-control' type="text" name="entry.1995235637.other_option_response" jsname="MfYA1e">
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <div class="col-sm-6 col-md-12">
                                    <p>{{ LANG.t('product_price_support','Quý khách muốn dịch vụ hỗ trợ nào từ Poolspa VN? ') }}</p>
                                </div>
                            </div>
                            <div class="form-group" id="support">
                                <div class="col-md-2">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="support">
                                          <input type="hidden" name="entry.2021061600" jsname="ekGZBc">
                                          <span>{{ LANG.t('product_price_matbang','Thiết kế mặt bằng') }}</span> 
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="support"> 
                                          <input type="hidden" name="entry.2021061600" jsname="ekGZBc">
                                          <span>{{ LANG.t('product_price_tech','Thiết kế HT kỹ thuật') }}</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="support">
                                          <input type="hidden" name="entry.2021061600" jsname="ekGZBc">
                                          <span>{{ LANG.t('product_price_trongoi',' Thiết kế 3D & trọn gói hồ bơi  ') }}</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="checkbox" name="support">
                                        <label>
                                          <input type="checkbox">
                                          <input type="hidden" name="entry.2021061600" jsname="ekGZBc"> 
                                          <span>{{ LANG.t('product_price_khaosat','Khảo sát mặt bằng') }}</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="support">
                                          <input type="hidden" name="entry.2021061600" jsname="ekGZBc"> 
                                          <span> {{ LANG.t('product_price_tuvan','Tư vấn kỹ thuật') }}</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="support">
                                          <input type="checkbox">
                                          <input type="hidden" name="entry.2021061600" jsname="ekGZBc"> 
                                          <span>{{ LANG.t('product_price_thietbi','Tư vấn thiết bị') }}</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <div class="col-sm-6 col-md-12">
                                    <p>{{ LANG.t('product_price_congnang','Quý khách muốn trang bị các công năng nào sau đây? ') }}</p>
                                </div>
                            </div>
                            <div class="form-group" id="congnang">
                                <div class="col-md-2">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="congnang">
                                          <input type="hidden" name="entry.432863465" jsname="ekGZBc"> 
                                          <span>{{ LANG.t('product_price_loc','Hệ thống thiết bị lọc') }}</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="congnang"> 
                                          <input type="hidden" name="entry.432863465" jsname="ekGZBc"> 
                                          <span>{{ LANG.t('product_price_xulynuoc','Hệ thống xử ly nước ') }}</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="congnang"> 
                                          <input type="hidden" name="entry.432863465" jsname="ekGZBc"> 
                                          <span>{{ LANG.t('product_price_jacuzzi','Hệ thống Jacuzzi') }} </span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="congnang"> 
                                          <input type="hidden" name="entry.432863465" jsname="ekGZBc"> 
                                          <span>{{ LANG.t('product_price_nguocdong','Hệ thống bơi ngược dòng') }} </span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="congnang">  
                                          <input type="hidden" name="entry.432863465" jsname="ekGZBc"> 
                                          <span>{{ LANG.t('product_price_thacnuoc','Hệ thống thác nước') }}</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-2 diff">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="congnang"> 
                                          <input type="hidden" name="entry.432863465" jsname="ekGZBc"> 
                                          <span>{{ LANG.t('product_price_other','Khác') }}</span>
                                          <input class='form-control' type="text" name="entry.432863465.other_option_response" jsname="MfYA1e">
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group" id="thietbi">
                                <div class="col-sm-6 col-md-12">
                                    <p>{{ LANG.t('product_price_trangthietbi','Quý khách muốn mua hồ bơi với trang thiết bị thế nào?') }}</p>
                                </div>
                                <div class="col-sm-12 col-md-4">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="thietbi">
                                          <input type="hidden" name="entry.940267223" jsname="ekGZBc"> 
                                          <span>{{ LANG.t('product_price_tot','Loại tốt') }}</span>
                                        </label>
                                      </div>
                                </div>
                                <div class="col-sm-12 col-md-4">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="thietbi">
                                          <input type="hidden" name="entry.940267223" jsname="ekGZBc"> 
                                          <span>{{ LANG.t('product_price_kha','Khá') }}</span>
                                        </label>
                                      </div>
                                </div>
                                <div class="col-sm-12 col-md-4">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="thietbi"> 
                                          <input type="hidden" name="entry.940267223" jsname="ekGZBc"> 
                                          <span>{{ LANG.t('product_price_tb','Trung bình') }}</span>
                                      </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <div class="col-sm-6 col-md-12">
                                    <p>{{ LANG.t('product_price_nhucau','Quý khách có thêm nhu cầu nào nữa trong những mặt hàng dưới đây của công ty  ') }}</p>
                                </div>
                            </div>
                            <div class="form-group" id="nhucau">
                                <div class="col-md-2">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="nhucau"> 
                                          <input type="hidden" name="entry.1153212567" jsname="ekGZBc"> 
                                          <span>{{ LANG.t('product_price_go','Gỗ ngoài trời ') }}</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="nhucau">  
                                          <input type="hidden" name="entry.1153212567" jsname="ekGZBc"> 
                                          <span>{{ LANG.t('product_price_gach','Gạch lát hồ bơi') }}</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="nhucau"> 
                                          <input type="hidden" name="entry.1153212567" jsname="ekGZBc"> 
                                          <span>{{ LANG.t('product_price_sauna','Phòng sauna ') }}</span> 
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="nhucau"> 
                                          <input type="hidden" name="entry.1153212567" jsname="ekGZBc"> 
                                          <span>{{ LANG.t('product_price_steam','Phòng Steam ') }}</span> 
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="nhucau"> 
                                          <input type="hidden" name="entry.1153212567" jsname="ekGZBc"> 
                                          <span>{{ LANG.t('product_price_masage','Hồ Jacuzzi (Hồ massage Thủy lực)') }} </span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox" name="nhucau"> 
                                          <input type="hidden" name="entry.1153212567" jsname="ekGZBc"> 
                                          <span>{{ LANG.t('product_price_bathroom','Phòng tắm ') }} </span> 
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <div class="col-sm-6 col-md-12">
                                    <p>{{ LANG.t('product_price_report','Cảm ơn quý khách đã điền đầy đủ thông tin, chúng tôi sẽ thông báo sớm cho quý khách kết quả.') }} </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="submit">
                            <button id="submit" type="submit" class="btn btn-default">{{ LANG.t('product_price_send','Gửi thông tin ') }} </button>
                        </div>
                    </div>
                </div>
            </form>    
        </div>
    </section>

</div>
 
{% include 'partials/partner.tpl' %}
{% endblock body %}

{% block custom_js %}
<script>
$(document).ready(function(){  

    $('.diff .checkbox label input:checkbox').change(function(){
         if($(this).is(':checked')){
              $(this).parent().children("input[type='hidden']").val('__other_option__');
         }else{
              // $(this).attr('disabled','disabled');
         }
    });
});

 $('.checkbox input:checkbox').click(function(){
       if($(this).is(':checked')){
            var vl = $(this).parent().children("span").html();
            $(this).parent().children("input[type='hidden']").val(vl);
       }
        else{              
           $(this).parent().children("input[type='hidden']").val('');
       }
  });

$("form").submit(function(){
	if($('input[name="loaihoboi"]:checked').length <= 0){
		alert('{{ LANG.t('product_price_none_loaihoboi','Bạn chưa chọn loại hồ bơi!') }}');
		return false;
	}
	if($('input[name="vitri"]:checked').length <= 0){
		alert('{{ LANG.t('product_price_none_vitri','Bạn chưa chọn vị trí hồ bơi!') }}');
		return false;
	}
	if($('input[name="odau"]:checked').length <= 0){
		alert('{{ LANG.t('product_price_none_odau','Bạn chưa chọn hồ bơi xây ở đâu!') }}');
		return false;
	}
	if($('input[name="hinhdang"]:checked').length <= 0){
		alert('{{ LANG.t('product_price_none_hinhdang','Bạn chưa chọn Hình dáng hồ bơi!') }}');
		return false;
	}
	if($('input[name="hoanthanh"]:checked').length <= 0){
		alert('{{ LANG.t('product_price_none_hoanthanh','Bạn chưa chọn thời gian hoàn thành!') }}');
		return false;
	}
	if($('input[name="support"]:checked').length <= 0){
		alert('{{ LANG.t('product_price_none_support','Bạn chưa chọn dịch vụ hỗ trợ!') }}');
		return false;
	}
	if($('input[name="congnang"]:checked').length <= 0){
		alert('{{ LANG.t('product_price_none_congnang','Bạn chưa chọn công năng hồ bơi!') }}');
		return false;
	}
	if($('input[name="thietbi"]:checked').length <= 0){
		alert('{{ LANG.t('product_price_none_thietbi','Bạn chưa chọn loại thiết bị!') }}');
		return false;
	}
	if($('input[name="nhucau"]:checked').length <= 0){
		alert('{{ LANG.t('product_price_none_nhucau','Bạn chưa chọn nhu cầu!') }}');
		return false;
	}
});
</script>
{% endblock custom_js %}