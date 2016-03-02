{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}
<section id="page-title">
    <div class="container">
        <h2 class="title">{{ data.getTitle }}</h2>
    </div>
</section><!-- #page-title -->

{{ breadcrumb }}
</header><!-- #header -->

<div class="page">
<div class="container">
    <div class="row">
        <div class="sidebar col-md-3">
            <div class="row">
                <div class="col-sm-6 col-md-12">
                    <section class="module" id="md-page">
                        <header>
                            <h3 class="title">{{ data.getTitle }}</h3>
                        </header>
                        <main>
                            <nav class="list">
                                <a bd-class="active"><i class="fa fa-caret-right"></i>{{ data.getTitle }}</a>
                            </nav><!-- .menu -->
                        </main>
                    </section><!-- #md-page -->
                </div>
            </div><!-- .row -->
        </div><!-- .sidebar -->

        <div class="col-md-9">
            <section class="field">
                <header>
                    <h2 class="title">{{ data.getTitle }}</h2>
                </header>
                <main class="content editor">
                    {{ data.getContent }}
                </main>
            </section><!-- .field -->
        </div><!-- .col-md-9 -->
    </div><!-- .row -->
</div><!-- .container -->
</div><!-- .page -->
<script type="text/javascript">
    var page_title = "{{ data.getTitle }}";
</script>
{{ article.js }}

{% endblock %}
{% block custom_js %}
{% endblock custom_js %}