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
    {% include 'partials/banner_page.tpl' %}
    <section class="container">
        <div class="row">
            <div class="col-md-3">
                {% include 'partials/sidebar.tpl' %} 
            </div>
            <div class="col-md-9">
                <div class="detail-pro-top">
                    <div class="row">
                        <div class="col-md-6">
                            <div id="imgdetail">
                                {% for data in library %}
                                    {% if data.getExtension !='pdf' %}
                                        <img src="{{ library[data.getId].getImageUrl }}">
                                    {% endif %}
                                {% endfor %}
                            </div>
                        </div>
                        <div class="col-md-6">
                        <form action="{{ BASE_URL }}product/dowloadFile" method="post" accept-charset="utf-8">
                            {% set i =0 %}
                            {% for itemFile in library %}
                            {% if i<1 %}
                            {% if itemFile.getExtension =='pdf' %}
                            {% set i=i+1 %}
                            <input type="text" hidden="hidden" name="file_name" value="{{ itemFile.getName }}.{{ itemFile.getExtension }}">
                            {% endif %}
                            {% endif %}                
                            {% endfor %}
                            <input type="submit" value="" class="submit-down">
                        </form>
                            <div class="info-product">
                                <div class="info-product-top">
                                    <h4>{{ data.getTitle }}</h4>
                                    <div class="price-detail">
                                        <h4>{{ data.getDiscountPrice | number_format }} {{ LANG.t('home_unit',' VND') }}</h4>
                                        <h2>{{ data.getPrice | number_format }} {{ LANG.t('home_unit',' VND') }}</h2>
                                    </div>
                                    <div class="desc">
                                        <p>{{ data.getIntro | raw }}</p>
                                    </div>
                                    
                                    <div class="number">
                                        <p>{{ LANG.t('product_number',' Số lượng:') }}</p>
                                        <div class="form-group">
                                            <input id="input_add_cart" class="form-control" type="number" value="1" min="1" max="10" />
                                        </div>
                                        <div class="buynow">
                                            <a href="{{ BASE_URL }}cart/add/{{ data.getId }}" title="{% lang product_buy_now_title = 'Mua ngay sản phẩm này' %}">
                                                {% lang product_buy_now = 'Đặt hàng' %}
                                            </a>
                                        </div>
                                    </div>
                                    <div class="hotline-pro">
                                        <img src="{{ PUBLIC_ASSETS_URL }}img/img-phone-pro.png" alt="">
                                        <p>0938238127 - Anh Hưng</p>
                                    </div>
                                </div>   
                            </div>
                        </div>
                    </div>
                </div>
                 <div class="content-detail-product">
                     <h5>{{ LANG.t('product_info_product',' Thông tin chi tiết:') }}</h5>
                     <div class="content">
                         {{ data.getContent | raw }}
                     </div>
                 </div>
                 <div class="comment">
                    <div class="fb-like" data-href="https://developers.facebook.com/docs/plugins/" data-layout="button" data-action="like" data-show-faces="true" data-share="true"></div>
                    <div class="fb-comments" data-href="http://localhost:8888/thucphamsach/" data-numposts="5"></div>
                </div>

                <div class="product product-concern">
                    <div class="title">
                        <h3>{{ LANG.t('product_concern',' SẢN PHẨM CÙNG DANH MỤC') }}</h3>
                        <p>{{ LANG.t('product_concern_desc',' Lựa chọn sản phẩm và chất lượng mang lại giá trị dinh dưỡng cao cho gia đình bạn') }}</p>
                    </div>
                    <div class="list-product">
                        <div class="row">
                            <div class="owl-carousel owl-theme owl-list-product">
                                {% for relatedPro in relatedProducts %}
                                    <div class="col-md-4 ">
                                        <div class="item-product">
                                            <a href="{{ relatedPro.getItemSlug }}">
                                                <div class="image">
                                                    <img src="{{ listFiles[relatedPro.getId].getImageThumbUrl(248, 181, 2) }}">
                                                </div>
                                            </a>
                                            <a href="{{ relatedPro.getItemSlug }}">
                                                <div class="content">
                                                    <h5>{{ relatedPro.getTitle }}</h5>
                                                    <h4>{{ relatedPro.getPrice | number_format }} {{ LANG.t('home_unit',' ₫ / Kg') }}</h4>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                {% endfor %}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="product product-concern product-concern-news">
                    <div class="title">
                        <h3>{{ LANG.t('product_news_concern',' TIN LIÊN QUAN') }}</h3>
                        <p>{{ LANG.t('product_news_concern_desc',' Lựa chọn sản phẩm và chất lượng mang lại giá trị dinh dưỡng cao cho gia đình bạn') }}</p>
                    </div>
                    <div class="list-product">
                        <div class="row">
                            <div class="owl-carousel owl-theme owl-list-product-news">
                                {% for relatedNewsPro in listProNews %}
                                    <div class="col-md-6">
                                        <div class="detail-news">
                                            <a href="{{ relatedNewsPro.getItemSlug }}" class="image"><img src="{{ filesListProNews[relatedNewsPro.getId].getImageThumbUrl(418, 245, 2) }}"></a>
                                            <div class="content-news-pro">
                                                <a href="{{ relatedNewsPro.getItemSlug }}"><h4>{{ relatedNewsPro.getTitle }}</h4></a>
                                                <p>{{ relatedNewsPro.getIntro [0:100]}}...</p>
                                                <a class="view-more" href="{{ relatedNewsPro.getItemSlug }}"><i class="fa fa-caret-right" aria-hidden="true"></i> Xem thêm</a>
                                            </div>
                                        </div>
                                    </div>
                                {% endfor %}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</section><!-- #main-page -->


{% endblock body %}

{% block custom_js %}
<script type="text/javascript">
$(document).ready(function(){
    $('#imgdetail').fotorama({
        nav : 'thumbs',
        width: '100%',
        fit : 'cover',
        minheight: '170',
        maxheight: '500',
        ratio: 16/9,
        thumbwidth : 110,
        thumbheight:100,
        thumbmargin :10,
        thumbborderwidth :2,
        allowfullscreen: true,
    });

    $('#content-product >h3').click(function(){
        $(this).parent().find('.editor').slideToggle(300);
    });

    $('#policy >h3').click(function(){
        $(this).parent().find('.editor').slideToggle(300);
    });

    $('#input_add_cart').bootstrapNumber();

    $('#add_cart').click(function(e){
        e.preventDefault();

        location.href = '{{ BASE_URL }}cart/add/{{ data.getId }}/' + $('#input_add_cart').val();
    });
    

    
});
</script>
<div id="fb-root"></div>
    <script>(function(d, s, id) {
      var js, fjs = d.getElementsByTagName(s)[0];
      if (d.getElementById(id)) return;
      js = d.createElement(s); js.id = id;
      js.src = "//connect.facebook.net/vi_VN/sdk.js#xfbml=1&version=v2.6";
      fjs.parentNode.insertBefore(js, fjs);
    }(document, 'script', 'facebook-jssdk'));</script>
{% endblock custom_js %}

