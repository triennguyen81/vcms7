
{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}
<script type="text/javascript">
    window.location = '/';
</script>
<section id="main-error">
    <div class="container">
        <div class="content">
        <br/><br/>
            <h4>THÔNG BÁO TRANG NÀY KHÔNG ĐƯỢC TÌM THẤY</h4>
             <a href=""  onclick="history.go(-1);" class="back">TRỞ VỀ</a>
                <div class="img-error">
                <img class="img-responsive" src="{{PUBLIC_ASSETS_URL}}img/404.jpg" alt="" />
                </div>
           
        </div>
    </div>
</section>

{% endblock %}
{% block custom_js %}
{% endblock custom_js %}
