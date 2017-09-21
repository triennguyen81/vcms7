<ol class="breadcrumb">
{% for folder in path %}
<li{% if loop.last %} class="active"{% endif %}>
    {% if not loop.last %}
        <a href="{{ MODULE_URL }}{{ action }}/{{ folder.getId ~ browserUrl }}" title="{% lang file_go_to_folder = 'Chuyển đến thư mục' %}: {{ folder.title }}">
            <i class="fa fa-folder"></i> {{ folder.title }}
        </a>
    {% else %}<i class="fa fa-folder"></i> {{ folder.title }}{% endif %}
</li>
{% endfor %}
</ol>
