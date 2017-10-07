<span class="category-title">{{ item.getTitle }}</span>
<div class="btn-group btn-group pull-right">
	{% hasperm 'accounting/category/edit' %}
    {#<a data-id="{{ item.getId }}" class="btn-edit btn btn-info clickable" href="#"><i class="clickable fa fa-edit"></i></a>#}
	<a data-id="{{ item.getId }}" class="btn-edit-open btn btn-info clickable" href="{{ MODULE_URL }}editcategory/{{ item.getId }}"><i class="clickable fa fa-pencil"></i></a>
    {% endperm %}
    {% if item.isLeaf %}
    	{% hasperm 'accounting/category/delete' %}
        <a href="{{ MODULE_URL }}deletecategory/{{ item.getId }}" class="clickable btn btn-danger"><i class="clickable fa fa-remove"></i></a>
        {% endperm %}
    {% endif %}
</div>
