{% extends 'layout.tpl' %}
{% block body %}
<section id="detail-page page-contact">
    <section class="container">
        <div class="menu-breadcrumb">
            <ul class="list breadcrumb">
                <div class="back">
                    <a href=""><i class="fa fa-angle-double-left"></i> Quay lại</a>
                </div>
                <li><a href=""><i class="fa fa-home"></i></a></li>
                <li>Liên hệ</li>
            </ul>
        </div>
        <div class="detail-contact">
            <h2>{% lang contact_title='Liên hệ' %}</h2>

            <div class="info-contact">
                <div class="row">
                    <div class="col-md-4">
                        <div class="info-detail-contact">
                            <img src="{{ PUBLIC_ASSETS_URL }}img/icon-contact1.png" alt="">
                            <div class="content-contact">
                                <h5>{% lang contact_title_address='Địa chỉ' %}:</h5>
                                <p>{% lang contact_address='97 Hàng Bông, Phường, Hàng Bông, Quận. Hoàn Kiếm, Hà Nội' %}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-detail-contact">
                            <img src="{{ PUBLIC_ASSETS_URL }}img/icon-contact2.png" alt="">
                            <div class="content-contact">
                                <h5>Phone:</h5>
                                <p>0903 44 66 56</p>
                                <h5>Fax:</h5>
                                <p>0903 44 66 56</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-detail-contact">
                            <img src="{{ PUBLIC_ASSETS_URL }}img/icon-contact3.png" alt="">
                            <div class="content-contact">
                                <h5>Email:</h5>
                                <p>Harryvu@kinhmat.com..vn</p>
                                <h5>Website:</h5>
                                <p>Matkinh.com.vn</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <form action="{{ BASE_URL }}contact" method="post" accept-charset="utf-8">
                <div class="form-contact">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="exampleInputEmail1">Họ và tên</label>
                            <input name="contacts_name" type="text" class="form-control" id="exampleInputEmail1" placeholder="">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Số điện thoại</label>
                            <input name="contacts_phone" type="phone" class="form-control" id="exampleInputEmail1" placeholder="">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Địa chỉ email</label>
                            <input name="contacts_email" type="email" class="form-control" id="exampleInputEmail1" placeholder="">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="exampleInputEmail1">Nội dung</label>
                            <textarea name="contacts_content" class="form-control" rows="7"></textarea>

                           <!-- <div id="img_cap" style="height:41px;width:100px;float:right;">
                                <img style="height:41px;" src="{{ captcha }}" />
                            </div>
                            <div style="float:right;">
                                <a id="reload" style="text-decoration: none;color:#333;cursor: pointer;">Tạo mới</a>
                            </div>  
                            <input style="width:100%;{% if error is defined %}border:1px solid red;{% endif %}" class="phone" name="contacts_code" type="text" placeholder="{% if error is defined %}{{ error.er }}{% else %}Mã bảo mật *{% endif %}" required="required" />-->
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-default">Gửi</button>
                </div>

            <div class="maps">
                <iframe src="{{ BASE_URL }}maps.php?address={% lang contact_address = '40/36 Lữ Gia, Phường 15, Quận 11, thành phố hồ chí minh' %}" width="600" height="450" frameborder="0" style="border:0" allowfullscreen></iframe>
            </div>
        </div>
            </form>
            
        <div class="list-partner">
            <?php require_once('main-partner.php');?>
        </div>
    </section>
</section><!-- #detail-page -->
<script type="text/javascript">                                     
// alert('asdasd');
// //Get captcha
// $(document).ready(function(){
//     $("#reload").click(function(){
//         alert('asdasd');
//         $.get("{{BASE_URL}}contact/captcha", function(data, status){
//            $('#img_cap').html(data); 
//             // alert("Data: " + data + "\nStatus: " + status);
//             $('#img_cap img').css("height","41px");
//         });
//     });
// });
</script>

{% endblock body %}
{% block rightsidebar %}
{# just for making global right sidebar blank in this view #}
{% endblock %}
