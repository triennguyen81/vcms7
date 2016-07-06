ID: {{ item.getId }}({{ item.getParentId }}) - {{ item.getLeft }} - {{ item.getTitle }} - {{ item.getRight }}
<div class="btn-group btn-group-xs pull-right">
	{% hasperm 'product/edit' %}
	<hasperm>
    <a data-id="{{ item.getId }}" class="btn-edit-open btn btn-info" href="#" onclick="openEdit('{{ MODULE_URL }}edit/{{ module }}/{{ item.getId }}')"><i class="clickable fa fa-pencil"></i></a>
    <a data-id="{{ item.getId }}" class="btn-edit btn btn-info clickable" href="#"><i class="clickable fa fa-edit"></i></a>
    </hasperm>
    {% endperm %}
    {% if item.isLeaf %}
    	{% hasperm 'product/delete' %}
    	<hasperm>
        <a data-objact="delete" data-objname="{{ item.getTitle }}" data-objid="{{ item.getId }}" data-toggle="modal" data-target="#modal-confirm" data-objurl="{{ MODULE_URL }}delete/{{ module }}/{{ item.getId }}" class="btn btn-danger"><i class="clickable fa fa-remove"></i></a>
        </hasperm>
        {% endperm %}
    {% endif %}
</div>
{% if ajax %}
{% include 'Category/itemhtml_js.tpl' %}
{% endif %}
