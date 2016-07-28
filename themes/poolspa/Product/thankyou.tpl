{% extends 'layout.tpl' %}
{% block body %}
<div id="main" role="main">
    <div class="banner-slider img-banner">
        <img src="{{ PUBLIC_ASSETS_URL }}img/bk-about.jpg" alt="">
    </div>
    <!--end banner slider-->

    <!--breadrumd-->
    <section class="container thankyou">
		<H2>{{ LANG.t('product_price_thankyou','Chúc mừng!') }}</H2>
		<H3>{{ LANG.t('product_price_thankyou_title','Bạn đã gửi thông tin thành công') }}</H3>
		<H5>{{ LANG.t('product_price_thankyou_desc','Chúng tôi sẽ kiểm tra thông tin và liên hệ bạn để được tư vấn tốt nhất, Xin cảm ơn đã liên hệ!') }}</H5>
		<a href="{{ BASE_URL }}">{{ LANG.t('product_price_homepage','Về trang chủ') }}</a>
	</section>
</div>
<style type="text/css">
	.thankyou{
		text-align: center;
	}
</style>
{% include 'partials/partner.tpl' %}
{% endblock body %}