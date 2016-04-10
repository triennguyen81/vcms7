{% extends 'layout.tpl' %}
{% block body %}
<div class="container">
    <main class="col-md-12 col-lg-10 wrapper">
        <div class="row">
            <article class="col-lg-8">
                <header>
                <h1>{{ data.getTitle }}</h1>
                </header><!-- .page-head -->
                {{ data.getContent | raw }}
            </article>
        </div>
    </main>
</div><!-- .container -->
{% endblock %}
