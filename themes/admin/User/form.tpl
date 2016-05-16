{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('user_index_header',"User") }} {% endblock %}
{% block body %}

<div class="col-md-12">
    <form method="post" action="{{ MODULE_URL }}save/{{ data.getId ? data.getId }}">
        <div class="box">
            df
        </div>
    </form>
</div>
{% endblock %}
