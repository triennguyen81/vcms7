{{ item.getTitle }}
<div class="btn-group pull-right">
	{% hasperm 'nolock' 'label/edit' %}
	<hasperm>
    <a data-id="{{ item.getId }}" class="btn-edit-open btn btn-info" href="#"><i class="clickable fa fa-pencil"></i></a>
    <a data-id="{{ item.getId }}" class="btn-edit btn btn-info clickable" href="#"><i class="clickable fa fa-edit"></i></a>
    </hasperm>
    {% endperm %}
    {% if item.isLeaf and not item.getKey %}
    	{% hasperm 'nolock' 'label/delete' %}
    	<hasperm>
        <a data-objact="delete" data-objname="{{ item.getTitle }}" data-objid="{{ item.getId }}" data-toggle="modal" data-target="#modal-confirm" data-objurl="{{ MODULE_URL }}delete/{{ item.getId }}" class="btn btn-danger"><i class="clickable fa fa-remove"></i></a>
        </hasperm>
        {% endperm %}
    {% endif %}
</div>
<div class="clearfix"></div>
{% if ajax %}
{% include 'Label/itemhtml_js.tpl' %}
{% endif %}
