{% extends 'layout.tpl' %}
{% block custom_css %}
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
                <div class="main-content-page">
                <div class="title-page">
                    <h4>{{ data.getTitle }}</h4>
                </div>
                    {{ data.getContent | raw }}
                </div>
            </div>
        </div>
         {% include 'partials/product_highlight.tpl' %}
    </section>
</section>
{% endblock %}
{% block custom_js %}
{% endblock custom_js %}
