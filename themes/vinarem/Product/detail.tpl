<<<<<<< HEAD
{% extends 'layout.tpl' %}

{% block custom_css %}
<style type="text/css">
#html5-watermark {
   display: none !important
}
</style>
{% endblock custom_css %}

{% block body %}

<section id="main-page">
    <div class="container">
        <div class="row">
            <div class="col-md-3"><!--col-3-->
                {% include 'partials/sidebar.tpl' %}
            </div><!--end col -3-->
            <div class="col-md-9">
                <section id="intro-product"><!--Intro-->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="wrapper-img">
                                <a class="html5lightbox" href="{{ listFiles[data.getId].getImageUrl }}">
                                    <img class="img-responsive" src="{{ listFiles[data.getId].getImageThumbUrl(600, 400) }}">
                                </a>
                            </div>
                        </div>
                        <div class="col-md-6"><!--col-md-6-->
                            <table class="table-responsive table-product">
                                <tr>
                                    <td>{{ LANG.t('product_name','Tên sản phẩm') }}</td>
                                    <td><span>{{data.getTitle}}</span></td>
                                </tr>
                                <tr>
                                    <td>{{ LANG.t('product_code','Mã sản phẩm') }}</td>
                                    <td>{{data.getCode}}</td>
                                </tr>
                                <tr>
                                    <td>{{ LANG.t('product_orgin','Xuất xứ') }}</td>
                                    <td>
                                        {% for lb,mi in listMadeIn %}
                                            {% if data.isInLabel(lb) %}
                                                {{ mi.getTitle }}<br/>
                                            {% endif %}
                                        {% endfor %}
                                    </td>
                                </tr>
                                <tr>
                                    <td>{{ LANG.t('product_status','Tình trạng') }}</td>
                                    <td>
                                        {% if data.isInLabel(9) %}
                                            {% lang product_in_stock = 'Còn hàng' %}
                                        {% else %}
                                            {% lang product_out_stock = 'Hết hàng' %}
                                        {% endif %}
                                    </td>
                                </tr>
                            </table>
                            <h4 id="h4info">Thông tin liên hệ</h4>
                            <table class="table-responsive table-contact">
                                <tr>
                                    <td>Khu vực 1</td>
                                    <td>
                                        Tân Bình, Tân Phú, Quận 5, Quận 6
                                        <span>0915 892 895</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Khu vực 2</td>
                                    <td>
                                        Gò Vấp, Phú Nhuận, Bình Thạnh, Quận 2
                                        <span>0916 353 522</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Khu vực 3</td>
                                    <td>
                                        Quận 1, Quận 3, Quận 4, Quận 7
                                        <span>0982 743 888</span>
                                    </td>
                                </tr>
                            </table>
                            <table class="thank">
                                <tr>
                                    <td>
                                        {{ LANG.t('product_thanhyou','cảm ơn quý khách đã xem sản phẩm ') }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        {{ LANG.t('product_sale','GIẢM 1% ĐẾN 10% KHI ĐẶT TRƯỚC 20  NGÀY') }}
                                    </td>
                                </tr>
                            </table>
                        </div><!--end col 6-->
                    </div>
                </section><!--end intro-->

                <div class="clearfix"></div>
                <section id="content-product"><!--content product-->
                    <h3>{{ LANG.t('product_detail_title','Chi tiết sản phẩm') }} </h3>
                    <div class="editor">
                        {{data.getContent | raw}}
                    </div>
                </section><!--end content-->

                <div class="clearfix"></div>
                <section id="policy"><!--policy-->
                    <h3>{{ LANG.t('product_policy_title','Chính sách bán hàng') }}</h3>
                    <div class="editor">
                        <p><span style="color: #000000;"><strong>Thông tin cơ bản</strong></span><br><span style="color: #000000;">- Cửa hàng mặt đường thuận tiện.</span><br><span style="color: #000000;">- Thông tin về giá sản phẩm là chính xác và là giá bán trực tiếp đến người tiêu dùng.</span><br><span style="color: #000000;">- Có bộ phận bảo hành, chăm sóc khách hàng riêng.</span><br><span style="color: #000000;">- Có đường dây nóng hỗ trợ khách về kỹ thuật: 0916 35 35 22</span><br><span style="color: #000000;">- Chúng tôi có 8 năm kinh nghiệm hoạt động trong lĩnh vực cung cấp Nội thất</span></p>
                        <p><span style="color: #000000;"><strong>Chính sách bảo hành</strong></span><br><span style="color: #000000;">- Các sản phẩm đều được bảo 12 tháng, với đội ngũ kỹ thuật chuyên nghiệp, tận tâm với khách hàng. Chúng tôi chịu trách nhiệm trước khách hàng về chất lượng của sản phẩm đảm bảo mang đến sự hài lòng nhất cho khách hàng khi sử dụng sản phẩm của<span style="color: #0000ff;"> <strong><a style="color: #0000ff;" title="VIANREM" href="http://www.vinarem.com/" target="_blank">VINAREM</a></strong></span>. Có ưu đãi đặc biệt với khách hàng quen thuộc. Bảo hành tại nhà, nhanh chóng và kịp thời khi nhận được phản hồi từ khách hàng trong vòng 12h.</span></p>
                        <p><span style="color: #000000;"><strong>Chính sách đặt hàng, mua hàng</strong></span><br><span style="color: #000000;">- Nhận đặt hàng qua điện thoại – (08) 62 75 29 29; Hotline: 0916 35 35 22.</span><br><span style="color: #000000;">- Qua chát yahoo, Skype, email: vinaremlove@gmail.com</span><br><span style="color: #000000;">- Qua Fax: (08) 3948 58 21</span><br><span style="color: #000000;">- Mua hàng trực tiếp tại cửa hàng</span><br><span style="color: #000000;">- Tư vấn tận tình và miễn phí.</span></p>
                        <p><span style="color: #000000;"><strong>Phương thức thanh toán</strong></span><br><span style="color: #000000;">* Sau khi hai bên thống nhất về thiết kế, chất liệu, màu sắc...khối lượng bên mua sẽ có một khoản đặt cọc trước cho bên bán để tiến hành thủ tục đặt hàng, làm hợp đồng mua bán.</span><br><span style="color: #000000;">- Thanh toán bằng tiền mặt hoặc chuyển khoản.</span><br><span style="color: #000000;">+ Giao hàng hoặc lắp đặt xong bàn giao nghiệm thu thanh toán số tiền còn lại.</span><br><span style="color: #000000;">+ Chuyển khoản cá nhân : Tên TK – Vũ Ngọc Anh – Số TK: 0071000809447 tại Ngân hàng Vietcombank Chi nhánh Cộng Hòa, Q. Tân Bình, TP. HCM.</span><br><br><span style="color: #000000;">- Vận chuyển tận nơi toàn quốc; Miễn phí trong nội thành; Vận chuyển hàng nhanh nhất có thể&nbsp;tùy vào đơn hàng.</span></p>
                        <p><span style="color: #000000;"><strong>Chính sách về sản phẩm khác</strong></span><br><span style="color: #000000;">- Có chương trình khuyến mại, tặng quà;</span><br><span style="color: #000000;">- Có hỗ trợ lắp đặt miễn phí;</span><br><span style="color: #000000;">- Tất cả các mặt hàng đang bán là hàng mới chưa qua sử dụng;</span><br><span style="color: #000000;">- Cửa hàng liên tục cập nhật sản phẩm mới;</span></p>
                    </div>
                </section><!--end policy-->

                <section id="relate-product">
                    <div class="relate-title">
                        <h3>{{ LANG.t('product_relate_title','Sản phẩm cùng danh mục') }}</h3>
                        <hr/>
                    </div>
                    <div class="clearfix"></div>
                    <section class="block"><!--block-->
                        <div class="row">
                        {% for product in relatedProducts %}
                            <div class="col-md-3 col-sm-4">
                                <div class="item">
                                    <a href="{{product.getItemSlug}}">
                                        <img class="img-responsive" src="{{ listFiles[product.getId].getImageThumbUrl(600, 400, 2) }}">
                                        <h3>{{ product.getTitle }}</h3>
                                    </a>
                                </div>
                            </div>
                        {% endfor %}
                        </div><!--row-->
                    </section><!--end bloock-->
                </section>
            </div>
        </div>
    </div>
</section>


{% endblock body %}

{% block custom_js %}
{% include 'partials/sidebar_js.tpl' %}
<script type="text/javascript">
$(document).ready(function(){
    $('#content-product >h3').click(function(){
        $(this).parent().find('.editor').slideToggle(300);
    });

    $('#policy >h3').click(function(){
        $(this).parent().find('.editor').slideToggle(300);
    });
});
</script>
{% endblock custom_js %}

=======
{% extends 'layout.tpl' %}

{% block custom_css %}
<style type="text/css">
#html5-watermark {
   display: none !important
}
</style>
{% endblock custom_css %}

{% block body %}

<section id="main-page">
    <div class="container">
        <div class="row">
            <div class="col-md-3"><!--col-3-->
                {% include 'partials/sidebar.tpl' %}
            </div><!--end col -3-->
            <div class="col-md-9">
                <section id="intro-product"><!--Intro-->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="wrapper-img">
                                <a class="html5lightbox" href="{{ listFiles[data.getId].getImageUrl }}">
                                    <img class="img-responsive" src="{{ listFiles[data.getId].getImageThumbUrl(600, 660, 2) }}">
                                </a>
                            </div>
                        </div>
                        <div class="col-md-6"><!--col-md-6-->
                            <table class="table-responsive table-product">
                                <tr>
                                    <td>{{ LANG.t('product_name','Tên sản phẩm') }}</td>
                                    <td><span>{{data.getTitle}}</span></td>
                                </tr>
                                <tr>
                                    <td>{{ LANG.t('product_code','Mã sản phẩm') }}</td>
                                    <td>{{data.getCode}}</td>
                                </tr>
                                <tr>
                                    <td>{{ LANG.t('product_orgin','Xuất xứ') }}</td>
                                    <td>
                                        {% for lb,mi in listMadeIn %}
                                            {% if data.isInLabel(lb) %}
                                                {{ mi.getTitle }}<br/>
                                            {% endif %}
                                        {% endfor %}
                                    </td>
                                </tr>
                                <tr>
                                    <td>{{ LANG.t('product_status','Tình trạng') }}</td>
                                    <td>
                                        {% if data.isInLabel(9) %}
                                            {% lang product_in_stock = 'Còn hàng' %}
                                        {% else %}
                                            {% lang product_out_stock = 'Hết hàng' %}
                                        {% endif %}
                                    </td>
                                </tr>
                            </table>
                            <h4 id="h4info">Thông tin liên hệ</h4>
                            <table class="table-responsive table-contact">
                                <tr>
                                    <td>Khu vực 1</td>
                                    <td>
                                        Tân Bình, Tân Phú, Quận 5, Quận 6
                                        <span>0915 892 895</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Khu vực 2</td>
                                    <td>
                                        Gò Vấp, Phú Nhuận, Bình Thạnh, Quận 2
                                        <span>0916 353 522</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Khu vực 3</td>
                                    <td>
                                        Quận 1, Quận 3, Quận 4, Quận 7
                                        <span>0982 743 888</span>
                                    </td>
                                </tr>
                            </table>
                            <table class="thank">
                                <tr>
                                    <td>
                                        {{ LANG.t('product_thanhyou','cảm ơn quý khách đã xem sản phẩm ') }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        {{ LANG.t('product_sale','GIẢM 1% ĐẾN 10% KHI ĐẶT TRƯỚC 20  NGÀY') }}
                                    </td>
                                </tr>
                            </table>
                        </div><!--end col 6-->
                    </div>
                </section><!--end intro-->

                <div class="clearfix"></div>
                <section id="content-product"><!--content product-->
                    <h3>{{ LANG.t('product_detail_title','Chi tiết sản phẩm') }} </h3>
                    <div class="editor">
                        {{data.getContent | raw}}
                    </div>
                </section><!--end content-->

                <div class="clearfix"></div>
                <section id="policy"><!--policy-->
                    <h3>{{ LANG.t('product_policy_title','Chính sách bán hàng') }}</h3>
                    <div class="editor">
                        <p><span style="color: #000000;"><strong>Thông tin cơ bản</strong></span><br><span style="color: #000000;">- Cửa hàng mặt đường thuận tiện.</span><br><span style="color: #000000;">- Thông tin về giá sản phẩm là chính xác và là giá bán trực tiếp đến người tiêu dùng.</span><br><span style="color: #000000;">- Có bộ phận bảo hành, chăm sóc khách hàng riêng.</span><br><span style="color: #000000;">- Có đường dây nóng hỗ trợ khách về kỹ thuật: 0916 35 35 22</span><br><span style="color: #000000;">- Chúng tôi có 8 năm kinh nghiệm hoạt động trong lĩnh vực cung cấp Nội thất</span></p>
                        <p><span style="color: #000000;"><strong>Chính sách bảo hành</strong></span><br><span style="color: #000000;">- Các sản phẩm đều được bảo 12 tháng, với đội ngũ kỹ thuật chuyên nghiệp, tận tâm với khách hàng. Chúng tôi chịu trách nhiệm trước khách hàng về chất lượng của sản phẩm đảm bảo mang đến sự hài lòng nhất cho khách hàng khi sử dụng sản phẩm của<span style="color: #0000ff;"> <strong><a style="color: #0000ff;" title="VIANREM" href="http://www.vinarem.com/" target="_blank">VINAREM</a></strong></span>. Có ưu đãi đặc biệt với khách hàng quen thuộc. Bảo hành tại nhà, nhanh chóng và kịp thời khi nhận được phản hồi từ khách hàng trong vòng 12h.</span></p>
                        <p><span style="color: #000000;"><strong>Chính sách đặt hàng, mua hàng</strong></span><br><span style="color: #000000;">- Nhận đặt hàng qua điện thoại – (08) 62 75 29 29; Hotline: 0916 35 35 22.</span><br><span style="color: #000000;">- Qua chát yahoo, Skype, email: vinaremlove@gmail.com</span><br><span style="color: #000000;">- Qua Fax: (08) 3948 58 21</span><br><span style="color: #000000;">- Mua hàng trực tiếp tại cửa hàng</span><br><span style="color: #000000;">- Tư vấn tận tình và miễn phí.</span></p>
                        <p><span style="color: #000000;"><strong>Phương thức thanh toán</strong></span><br><span style="color: #000000;">* Sau khi hai bên thống nhất về thiết kế, chất liệu, màu sắc...khối lượng bên mua sẽ có một khoản đặt cọc trước cho bên bán để tiến hành thủ tục đặt hàng, làm hợp đồng mua bán.</span><br><span style="color: #000000;">- Thanh toán bằng tiền mặt hoặc chuyển khoản.</span><br><span style="color: #000000;">+ Giao hàng hoặc lắp đặt xong bàn giao nghiệm thu thanh toán số tiền còn lại.</span><br><span style="color: #000000;">+ Chuyển khoản cá nhân : Tên TK – Vũ Ngọc Anh – Số TK: 0071000809447 tại Ngân hàng Vietcombank Chi nhánh Cộng Hòa, Q. Tân Bình, TP. HCM.</span><br><br><span style="color: #000000;">- Vận chuyển tận nơi toàn quốc; Miễn phí trong nội thành; Vận chuyển hàng nhanh nhất có thể&nbsp;tùy vào đơn hàng.</span></p>
                        <p><span style="color: #000000;"><strong>Chính sách về sản phẩm khác</strong></span><br><span style="color: #000000;">- Có chương trình khuyến mại, tặng quà;</span><br><span style="color: #000000;">- Có hỗ trợ lắp đặt miễn phí;</span><br><span style="color: #000000;">- Tất cả các mặt hàng đang bán là hàng mới chưa qua sử dụng;</span><br><span style="color: #000000;">- Cửa hàng liên tục cập nhật sản phẩm mới;</span></p>
                    </div>
                </section><!--end policy-->

                <section id="relate-product">
                    <div class="relate-title">
                        <h3>{{ LANG.t('product_relate_title','Sản phẩm cùng danh mục') }}</h3>
                        <hr/>
                    </div>
                    <div class="clearfix"></div>
                    <section class="block"><!--block-->
                        <div class="row row-product">
                        {% for product in relatedProducts %}
                            <div class="col-md-3 col-sm-4 col-product">
                                <div class="item">
                                    <a href="{{product.getItemSlug}}">
                                        <img class="img-responsive" src="{{ listFiles[product.getId].getImageThumbUrl(600, 535, 2) }}">
                                        <h3>{{ product.getTitle }}</h3>
                                    </a>
                                </div>
                            </div>
                        {% endfor %}
                        </div><!--row-->
                    </section><!--end bloock-->
                </section>
            </div>
        </div>
    </div>
</section>


{% endblock body %}

{% block custom_js %}
{% include 'partials/sidebar_js.tpl' %}
<script type="text/javascript">
$(document).ready(function(){
    $('#content-product >h3').click(function(){
        $(this).parent().find('.editor').slideToggle(300);
    });

    $('#policy >h3').click(function(){
        $(this).parent().find('.editor').slideToggle(300);
    });
});
</script>
{% endblock custom_js %}

>>>>>>> 64722b36a35888b47a721b046d85af430aa1a85f
