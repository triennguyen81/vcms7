{% if item.hasChildren %}<a data-id="{{ item.getId }}" class="area-plus" href="{{ MODULE_URL }}loadchildren"><i class="fa fa-plus-circle text-green"></i></a>{% endif %}
<span class="area-title">{{ item.getTitle }}</span>
<div class="btn-group pull-right">
	{% hasperm 'location/area/edit' %}
	<hasperm>
    <a data-id="{{ item.getId }}" class="btn-edit btn btn-info clickable" href="#"><i class="clickable fa fa-edit"></i></a>
	<a class="btn-edit-open btn btn-info clickable" href="{{ MODULE_URL }}edit/{{ item.getId }}"><i class="clickable fa fa-pencil"></i></a>
    </hasperm>
    {% endperm %}
    {% if item.isLeaf %}
    	{% hasperm 'location/area/delete' %}
    	<hasperm>
        <a data-objact="delete" data-objname="{{ item.getTitle }}" data-objid="{{ item.getId }}" data-toggle="modal" data-target="#modal-confirm" data-objurl="{{ MODULE_URL }}delete/{{ module }}/{{ item.getId }}" class="clickable btn btn-danger"><i class="clickable fa fa-remove"></i></a>
        </hasperm>
        {% endperm %}
    {% endif %}
</div>
