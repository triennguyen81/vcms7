{% extends 'layout.tpl' %}
{% block body %}
<div id="main" role="main">
    <div class="banner-slider img-banner">
        <img src="{{ PUBLIC_ASSETS_URL }}img/bk-about.jpg" alt="">
    </div>
    <!--end banner slider-->

    <!--breadrumd-->
    <section class="container thankyou">
    {% if err %}
    	<H2>{{ LANG.t('email_err','Gửi email không thành công') }}</H2>
		<H3>{{ err }}</H3>		
		<a href="{{ BASE_URL }}">{{ LANG.t('product_price_homepage','Về trang chủ') }}</a>    
	{% endif %}
	</section>
</div>
<style type="text/css">
	.thankyou{
		text-align: center;
	}
</style>
{% include 'partials/partner.tpl' %}
{% endblock body %}