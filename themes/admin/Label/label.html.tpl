{{ item.getTitle }}
<div class="btn-group pull-right">
	{% hasperm 'nolock' 'label/edit' %}
    <a data-id="{{ item.getId }}" class="btn-edit btn btn-info clickable" href="#"><i class="clickable fa fa-edit"></i></a>
	<a class="btn-edit-open btn btn-info clickable" href="{{ MODULE_URL }}edit/{{ item.getId }}"><i class="clickable fa fa-pencil"></i></a>
    {% endperm %}
    {% if item.isLeaf and not item.getKey %}
	{% hasperm 'nolock' 'label/delete' %}
    <a data-toggle="modal" data-target="#modal-confirm" data-url="{{ MODULE_URL }}delete/{{ item.getId }}" class="btn btn-danger clickable"><i class="clickable fa fa-remove"></i></a>
    {% endperm %}
    {% endif %}
</div>
<div class="clearfix"></div>
