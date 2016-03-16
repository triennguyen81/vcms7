{{ item.getTitle }}
<div class="btn-group btn-group-xs pull-right">
    {% if ADMIN.hasPermission('category/edit') %}
        <a data-id="{{ item.getId }}" class="btn-edit btn btn-info clickable">{{ LANG.t('categories_edit_fast',"Sửa Tiêu đề") }}</a>
        <a data-id="{{ item.getId }}" class="btn-edit btn btn-info" href="{{ MODULE_URL }}edit/{{ item.getId }}"><i class="clickable fa fa-edit"></i></a>
    {% endif %}
    {% if ADMIN.hasPermission('category/delete') %}
    {% if item.isLeaf %}
        <a data-objact="delete" data-objname="{{ item.getTitle }}" data-objid="{{ item.getId }}" data-toggle="modal" data-target="#modal-confirm" class="btn btn-danger"><i class="clickable fa fa-remove"></i></a>
    {% endif %}
    {% endif %}
</div>
{% if ajax %}
{% include 'Category/itemhtml_js.tpl' %}
{% endif %}