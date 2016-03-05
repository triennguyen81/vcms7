{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}
<section id="wrap-breadcrumb">
<div class="container">
    <div class="row">
        <div class="col-md-3">
        </div>

        <div class="col-md-9">
        </div>
    </div><!-- .row -->
</div><!-- .container -->
</section><!-- #wrap-breadcrumb -->

<div id="article-page" class="page">
<div class="container">
    <header class="page-head spec-head">
        <h2 class="title">{{ data.getTitle }}</h2>
    </header><!-- .page-head -->
    <main>
        <section id="article">
            <h1 class="title">{{ data.getTitle }}</h1>
            <div class="content editor">
                {# Just for testing #}
                <a href="{{ BASE_URL }}{{ data.getItemSlug() }}">Test item slug</a>
                {{ data.getContent }}
            </div>
        </section><!-- #article -->
    </main>
</div><!-- .container -->
</div><!-- #article-page -->
{% endblock %}
{% block custom_js %}
{% endblock custom_js %}
