{% extends 'layout.tpl' %}
{% block body %}
<div id="main" role="main">
    <div class="banner-slider img-banner">
        <img src="{{ PUBLIC_ASSETS_URL }}img/bk-about.jpg" alt="">
    </div>
    <!--end banner slider-->

    <!--breadrumd-->
    <section class="container thankyou">
		<H2>{{ LANG.t('global_page_note_found','Trang không tìm thấy trang yêu cầu!') }}</H2>
		<img src="{{ PUBLIC_ASSETS_URL }}img/404.png">
		<a href="{{ BASE_URL }}">{{ LANG.t('product_price_homepage','Về trang chủ') }}</a>
	</section>
</div>
<style type="text/css">
	body{
		background: #f8f8f8
	}
	.thankyou{
		text-align: center;
	}
	.thankyou a{
		display: block;
		font-weight: bold;
	}
</style>
{% include 'partials/partner.tpl' %}
{% endblock body %}