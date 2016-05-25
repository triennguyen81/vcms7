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
                            <h4>{% lang recruitment_sidebar='Vị trí tuyển dụng' %}</h4>
                        </div>
                        <div class="list-recruitment">
                            <ul>
                                {% for item in listArticle %}
                                <li>
                                    <a href="{{ item.getItemSlug }}">
                                        {% set compare= "now"|date('Y-m-d') - item.getDate|date('Y-m-d') %}
                                        {% set deadlinenew= SETTING.s('recruitment_deadlinenew','3') %}
                                        <h5>{{ item.getTitle }}<span>{% if compare < deadlinenew %}New{% endif %}</span></h5>
                                        <p><i class="fa fa-long-arrow-right"></i>{{ item.getDate|date("d/m/Y") }}</p>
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
                        <br>
                        <h6>{% lang recruitment_title='Thông tin liên hệ' %}</h6><br>
                        <p>{% lang recruitment_nameroom='Phòng Hành chính & Nhân sự - Công Ty TNHH ' %}</p>
                        <p>{% lang recruitment_titleadd='Địa chỉ' %}: {% lang recruitment_address='24 Nguyễn Bỉnh Khiêm, P. Đa Kao, Q.1, TP. HCM.' %}</p>
                        <p>{% lang recruitment_titlephone='Điện thoại' %}: {% lang recruitment_phone='08 391 06562' %}, {% lang recruitment_titleemail='Email' %}:  {% lang recruitment_email='info@cityland.com.vn.' %}</p>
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
