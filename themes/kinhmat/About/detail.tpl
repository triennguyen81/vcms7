{% extends 'layout.tpl' %}
{% block body %}
<section id="main-home">
    <section class="container">
        {% include 'partials/breadcrumb.tpl' %}

        <div class="main-news">
            <div class="main-news-detail main-about">
                <h4>{{ data.getTitle }}</h4>

                <div class="content-news-detail">
                    {{ data.getContent | raw }}
                </div>
            </div>
        </div>

        <div class="list-partner">
            {% include 'partials/partner.tpl' %}
        </div>

    </section>
        
</section><!-- #page-header -->

{% endblock %}
{% block rightsidebar %}
{# just for making global right sidebar blank in this view #}
{% endblock %}
