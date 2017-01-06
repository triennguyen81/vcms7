{{ item.getTitle }}
<div class="btn-group btn-group-xs pull-right">
    <a title="{{ LANG.t('menu_object_type',"Loại đối tượng liên kết") }}" disabled class="btn-default btn">{{ item.getObjectType }}</a>
    <a title="{{ LANG.t('menu_choose_target',"Chọn cách mở") }}" class="clickable btn btn-info" data-toggle="dropdown" href="#">
        <i class="clickable fa fa-external-link"></i>
    </a>
    <ul class="dropdown-menu">
      <li role="presentation"><a id="a{{ item.getId }}-1" data-id="{{ item.getId }}" data-type="_blank" class="target clickable" role="menuitem" tabindex="-1" href="#"><i class="fa fa-check i{{ item.getId }}{% if item.getTarget is same as("_blank") %} text-green{% else %} text-white{% endif %}" id="ia{{ item.getId }}-1"></i>_blank</a></li>
      <li role="presentation"><a id="a{{ item.getId }}-2" data-id="{{ item.getId }}" data-type="_self" class="target clickable" role="menuitem" tabindex="-1" href="#"><i class="fa fa-check i{{ item.getId }}{% if item.getTarget is same as("_self") %} text-green{% else %} text-white{% endif %}" id="ia{{ item.getId }}-2"></i>_self</a></li>
      <li role="presentation"><a id="a{{ item.getId }}-3" data-id="{{ item.getId }}" data-type="_parent" class="target clickable" role="menuitem" tabindex="-1" href="#"><i class="fa fa-check i{{ item.getId }}{% if item.getTarget is same as("_parent") %} text-green{% else %} text-white{% endif %}" id="ia{{ item.getId }}-3"></i>_parent</a></li>
      <li role="presentation"><a id="a{{ item.getId }}-4" data-id="{{ item.getId }}" data-type="_top" class="target clickable" role="menuitem" tabindex="-1" href="#"><i class="fa fa-check i{{ item.getId }}{% if item.getTarget is same as("_top") %} text-green{% else %} text-white{% endif %}" id="ia{{ item.getId }}-4"></i>_top</a></li>
    </ul>
    <a title="{{ LANG.t('menu_item_btn_edit',"Đổi tiêu đề") }}" data-id="{{ item.getId }}" class="clickable btn-edit btn btn-info"><i class="clickable fa fa-edit"></i></a>
    <a title="{{ LANG.t('menu_item_btn_delete',"Xoá thành phần này") }}" data-objact="delete" data-objname="{{ item.getTitle }}" data-objid="{{ item.getId }}" data-toggle="modal" data-target="#modal-confirm" class="clickable btn btn-danger"><i class="clickable fa fa-remove"></i></a>
</div>
{% if ajax %}
{% include 'Menu/menuitemhtml_js.tpl' %}
{% endif %}
