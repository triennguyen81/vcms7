{% extends 'layout.tpl' %}
{% block body %}
{% for key, module in modules %}
    {% if loop.index%2 %}<div class="row">{% endif %}
        <div class="col-md-6">
            <div class="box box-solid">
                <div class="box-header width-border">
                    <h3 class="box-title">{{ module.getTitle() }}</h3>
                </div>
                <div class="box-body">
                    <dt>Description</dt>
                    <dd>{{ module.getDescription() }}</dd>
                </div>
            </div>
        </div>
    {% if not loop.indexindex%2 %}</div>{% endif %}
{% endfor %}

{% endblock %}
