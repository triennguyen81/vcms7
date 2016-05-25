{% extends 'layout.tpl' %}
{% block body %}
<section id="page-header" class="page-news">
    <section class="container">
        {% include 'partials/breadcrumb.tpl' %}
        <div class="main-recruitment">
            <div class="row">
                <div class="col-md-3">
                    <div class="sidebar-recruitment">
                        <div class="title">
                            <h4>{% lang supportcustomer_sidebar='Hổ trợ khách hàng' %}</h4>
                        </div>
                        <div class="list-recruitment">
                            <ul>
                                {% for item in listArticle %}
                                <li>
                                    <a href="{{ item.getItemSlug }}">
                                        {% set compare= "now"|date('Y-m-d') - item.getDate|date('Y-m-d') %}
                                        <h5>{{ item.getTitle }}</h5>
                                        <p></p>
                                    </a>
                                </li>
                                {% endfor %}   
                            </ul>
                        </div>
                    </div>
                </div> <!-- end col-md-2 title-recruitment -->

                <div class="col-md-9">
                    <div class="main-content-recruitment">
                        <div class="title">
                            <h4>{{ data.getTitle }}</h4>
                            <p><i class="fa fa-long-arrow-right"></i>{{ date.getDate|date("d/m/Y") }}</p>
                        </div>
                        {{ data.getContent | raw }}
                    </div>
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
