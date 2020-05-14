<span class="category-title">{{ item.getTitle }}</span>
<div class="btn-group btn-group pull-right">
{% hasperm 'category/' ~ module ~ '/edit' %}
	<a title="Convert this category to tag" class="btn btn-info btn-xs clickable" href="{{ MODULE_URL }}totag/{{ item.getId }}"><i class="clickable fa fa-tags"></i></a>
    <a data-id="{{ item.getId }}" class="btn-edit btn btn-xs btn-info clickable" href="#"><i class="clickable fa fa-edit"></i></a>
	<a data-id="{{ item.getId }}" class="btn-edit-open btn btn-xs btn-info clickable" href="{{ MODULE_URL }}edit/{{ module }}/{{ item.getId }}"><i class="clickable fa fa-pencil"></i></a>
{% endperm %}
{% if item.isLeaf %}
	{% hasperm 'category/' ~ module ~ '/delete' %}
    	<a data-url="{{ MODULE_URL }}delete/{{ module }}/{{ item.getId }}" data-title="{{ item.getTitle }}" data-toggle="modal" data-target="#modal-confirm" class="clickable btn btn-xs btn-danger"><i class="clickable fa fa-remove"></i></a>
    {% endperm %}
{% endif %}
</div>
