{% extends 'layout.tpl' %}
{% block body %}
<div class="home-content">
    <div class="container">
        <div class="home-content-detail">
            {{ article.getContent | raw }}
        </div>
    </div>
</div>
{% endblock %}
