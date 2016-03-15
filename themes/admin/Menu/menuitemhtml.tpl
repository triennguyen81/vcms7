{{ menuitem.getTitle }}
<div class="btn-group btn-group-xs pull-right">
    <a disabled class="btn-default btn">{{ menuitem.getObjectType }}</a>
    <a class="btn btn-info" data-toggle="dropdown" href="#">
        <i class="clickable fa fa-external-link"></i>
    </a>
    <a data-id="{{ menuitem.getId }}" class="btn-edit btn btn-info"><i class="clickable fa fa-edit"></i></a>
    <a class="btn btn-danger"><i class="clickable fa fa-remove"></i></a>
    <ul class="dropdown-menu">
      <li role="presentation"><a id="a{{ menuitem.getId }}-1" data-id="{{ menuitem.getId }}" data-type="_blank" class="target clickable" role="menuitem" tabindex="-1" href="#"><i class="fa fa-check i{{ menuitem.getId }}{% if item.getTarget is same as("_blank") %} text-green{% else %} text-white{% endif %}" id="ia{{ menuitem.getId }}-1"></i>_blank</a></li>
      <li role="presentation"><a id="a{{ menuitem.getId }}-2" data-id="{{ menuitem.getId }}" data-type="_self" class="target clickable" role="menuitem" tabindex="-1" href="#"><i class="fa fa-check i{{ menuitem.getId }}{% if item.getTarget is same as("_self") %} text-green{% else %} text-white{% endif %}" id="ia{{ menuitem.getId }}-2"></i>_self</a></li>
      <li role="presentation"><a id="a{{ menuitem.getId }}-3" data-id="{{ menuitem.getId }}" data-type="_parent" class="target clickable" role="menuitem" tabindex="-1" href="#"><i class="fa fa-check i{{ menuitem.getId }}{% if item.getTarget is same as("_parent") %} text-green{% else %} text-white{% endif %}" id="ia{{ menuitem.getId }}-3"></i>_parent</a></li>
      <li role="presentation"><a id="a{{ menuitem.getId }}-4" data-id="{{ menuitem.getId }}" data-type="_top" class="target clickable" role="menuitem" tabindex="-1" href="#"><i class="fa fa-check i{{ menuitem.getId }}{% if item.getTarget is same as("_top") %} text-green{% else %} text-white{% endif %}" id="ia{{ menuitem.getId }}-4"></i>_top</a></li>
    </ul>
</div>
{% include 'Menu/menuitemhtml_js.tpl' %}
