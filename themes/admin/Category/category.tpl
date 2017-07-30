<span class="category-title">{{ item.getTitle }}</span>
<div class="btn-group btn-group pull-right">
	{% hasperm 'category/edit' %}
    <a data-id="{{ item.getId }}" class="btn-edit btn btn-info clickable" href="#"><i class="clickable fa fa-edit"></i></a>
	<a data-id="{{ item.getId }}" class="btn-edit-open btn btn-info clickable" href="{{ MODULE_URL }}edit/{{ module }}/{{ item.getId }}"><i class="clickable fa fa-pencil"></i></a>
    {% endperm %}
    {% if item.isLeaf %}
    	{% hasperm 'category/delete' %}
        <a data-objact="delete" data-objname="{{ item.getTitle }}" data-objid="{{ item.getId }}" data-toggle="modal" data-target="#modal-confirm" data-objurl="{{ MODULE_URL }}delete/{{ module }}/{{ item.getId }}" class="clickable btn btn-danger"><i class="clickable fa fa-remove"></i></a>
        {% endperm %}
    {% endif %}
</div>
