{% extends 'layout.tpl' %}
{% block body %}
{% for key, module in modules %}
    {% if loop.index%2 %}<div class="row">{% endif %}
        <div class="col-md-6">
            <div class="box box-solid">
                <div class="box-header width-border">
                    <h3 class="box-title">{{ module.getTitle() }} - v{{ module.getVersion() }}</h3>
                </div>
                <div class="box-body">
                    {{ module.getDescription() }}<br />
                    {% if module.isAdmin() %}<a href="{{ BASE_URL }}{{ BASE_ADMIN }}{{ BASE_MODULE }}/disableadmin/{{ module.getId() }}">{{ LANG.get('module_is_admin','Disable Admin') }}</a>
                    {% else %}<a href="{{ BASE_URL }}{{ BASE_ADMIN }}{{ BASE_MODULE }}/enableadmin/{{ module.getId() }}">{{ LANG.get('module_not_admin','Enable Admin') }}</a>{% endif %} |
                    {% if module.isPublic() %}<a href="{{ BASE_URL }}{{ BASE_ADMIN }}{{ BASE_MODULE }}/disablepublic/{{ module.getId() }}">{{ LANG.get('module_is_public','Disable Public') }}</a>
                    {% else %}<a href="{{ BASE_URL }}{{ BASE_ADMIN }}{{ BASE_MODULE }}/enablepublic/{{ module.getId() }}">{{ LANG.get('module_not_public','Enable Public') }}</a>{% endif %} |
                    {% if module.getStatus() %}<a href="{{ BASE_URL }}{{ BASE_ADMIN }}{{ BASE_MODULE }}/disable/{{ module.getId() }}">{{ LANG.get('module_status_endable','Disable Module') }}</a>
                    {% else %}<a href="{{ BASE_URL }}{{ BASE_ADMIN }}{{ BASE_MODULE }}/enable/{{ module.getId() }}">{{ LANG.get('module_status_disable','Enable Module') }}</a>{% endif %}
                </div>
            </div>
        </div>
    {% if not loop.index%2 or loop.last %}</div>{% endif %}
{% endfor %}
{% endblock %}
