{% extends 'layout.tpl' %}

{% block custom_css %}
<style type="text/css">
	#page404 .error-content {
		margin-left: 0
	}
</style>
{% endblock custom_css %}

{% block header %}
    {{ LANG.t('error_page404_header', 'Trang lỗi 404') }}
{% endblock header %}

{% block body %}
<div id="page404" class="error-page">
    <!--<h2 class="headline text-yellow">404</h2>-->

    <div class="error-content">
        <h3>
        	<i class="fa fa-warning text-yellow"></i>
        	{% lang error_page404_title = 'Không tìm thấy trang yêu cầu.' %}
        </h3>
    </div><!-- .error-content -->
</div><!-- .error-page -->
{% endblock body %}