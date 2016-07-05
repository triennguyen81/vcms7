{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}
<section id="main-home">
    <div class="main-content-home">
        <div class="home-about">
            <section class="container">
                <div class="main-home-about">
                    <div class="row">
                        <div class="col-md-5">
                            <div class="content-home-about-left">
                                <img src="{{PUBLIC_ASSETS_URL}}/img/bk-home-about-left.png" alt="">
                                <div class="image">
                                    <img src="{{ listFiles[data.GetId].getImageUrl }}" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="content-home-about-right">
                                {{ data.getContent | raw }}
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

       <!--  <div class="image-about">
            <section class="container">
                <div class="col-md-4">
                    <div class="image">
                        <img src="img/img-about.png" alt="">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="image">
                        <img src="img/img-about1.png" alt="">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="image">
                        <img src="img/img-about2.png" alt="">
                    </div>
                </div>
            </section>
        </div> -->
    </div>
</section><!-- #page-header -->
{% endblock %}
{% block custom_js %}
{% endblock custom_js %}
