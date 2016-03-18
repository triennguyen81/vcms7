{{ item.getTitle }}
<div class="btn-group btn-group-xs pull-right">
    {% if ADMIN.hasPermission('category/edit') %}
        <a data-id="{{ item.getId }}" class="btn-edit-open btn btn-info" href="#" onclick="openEdit('{{ MODULE_URL }}moduleedit/{{ module }}/{{ item.getId }}')"><i class="clickable fa fa-pencil"></i></a>
        <a data-id="{{ item.getId }}" class="btn-edit btn btn-info clickable" href="#"><i class="clickable fa fa-edit"></i></a>
    {% endif %}
    {% if ADMIN.hasPermission('category/delete') %}
    {% if item.isLeaf %}
        <a data-objact="delete" data-objname="{{ item.getTitle }}" data-objid="{{ item.getId }}" data-toggle="modal" data-target="#modal-confirm" data-objurl="{{ MODULE_URL }}moduledelete/{{ module }}/{{ item.getId }}" class="btn btn-danger"><i class="clickable fa fa-remove"></i></a>
    {% endif %}
    {% endif %}
</div>
{% if ajax %}
{% include 'Category/itemhtml_js.tpl' %}
{% endif %}
