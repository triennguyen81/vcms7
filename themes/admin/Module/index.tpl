{% extends 'layout.tpl' %}
{% block header %}{{ LANG.get('module_index_header',"Quản lý module") }} {% endblock %}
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
                    {% if module.isAdmin() %}<a href="{{ MODULE_URL }}/disableadmin/{{ module.getId() }}">{{ LANG.get('module_disable_admin','Tắt Admin') }}</a>
                    {% else %}<a href="{{ MODULE_URL }}/enableadmin/{{ module.getId() }}">{{ LANG.get('module_enable_admin','Bật Admin') }}</a>{% endif %} |
                    {% if module.isPublic() %}<a href="{{ MODULE_URL }}/disablepublic/{{ module.getId() }}">{{ LANG.get('module_disable_public','Tắt Public') }}</a>
                    {% else %}<a href="{{ MODULE_URL }}/enablepublic/{{ module.getId() }}">{{ LANG.get('module_enable_public','Bật Public') }}</a>{% endif %} |
                    {% if module.getStatus() %}<a href="{{ MODULE_URL }}/disable/{{ module.getId() }}">{{ LANG.get('module_disable_status','Tắt') }}</a>
                    {% else %}<a href="{{ MODULE_URL }}/enable/{{ module.getId() }}">{{ LANG.get('module_enable_status','Bật') }}</a>{% endif %}
                </div>
            </div>
        </div>
    {% if not loop.index%2 or loop.last %}</div>{% endif %}
{% endfor %}
{% endblock %}
