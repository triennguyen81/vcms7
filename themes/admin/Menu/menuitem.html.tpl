{{ item.getTitle }}
<div class="btn-group btn-group-xs pull-right">
    <a title="{{ LANG.t('menu_object_type',"Loại đối tượng liên kết") }}" disabled class="btn-default btn">{{ item.getObjectType }}</a>
    <a data-toggle="lightbox" data-remote="{{ MODULE_URL }}image/{{ item.getId }}" data-title="{% lang menu_image = 'Hình đại diện' %}" title="{% lang menu_image = 'Hình đại diện' %}" class="clickable btn btn-info" href="#"><i class="fa fa-photo clickable"></i></a>
    <a title="{% lang menu_visible = 'Hiển thị' %}" class="clickable btn btn-info menu-dropdown" href="#" data-target="#menu-visible-{{ item.getId }}"><i class="clickable fa fa-eye"></i></a>
    <ul id="menu-visible-{{ item.getId }}" class="dropdown-menu-items dropdown-menu">
      <li role="presentation"><a data-id="{{ item.getId }}" data-visible="0" class="menu-visible clickable" role="menuitem" tabindex="-1" href="#"><i class="fa fa-check{% if item.getVisible == 0 %} text-green{% else %} text-white{% endif %}"></i> {% lang menu_visible_none = 'Không' %}</a></li>
      <li role="presentation"><a data-id="{{ item.getId }}" data-visible="1" class="menu-visible clickable" role="menuitem" tabindex="-1" href="#"><i class="fa fa-check{% if item.getVisible == 1 %} text-green{% else %} text-white{% endif %}"></i> {% lang menu_visible_admin = 'Chỉ quản trị viên' %}</a></li>
      <li role="presentation"><a data-id="{{ item.getId }}" data-visible="2" class="menu-visible clickable" role="menuitem" tabindex="-1" href="#"><i class="fa fa-check{% if item.getVisible == 2 %} text-green{% else %} text-white{% endif %}"></i> {% lang menu_visible_all = 'Tất cả' %}</a></li>
    </ul>
    <a title="{% lang menu_choose_target = 'Chọn cách mở' %}" class="clickable btn btn-info menu-dropdown" href="#" data-target="#menu-target-{{ item.getId }}">
        <i class="clickable fa fa-external-link"></i>
    </a>
    <ul id="menu-target-{{ item.getId }}" class="dropdown-menu-items dropdown-menu">
      <li role="presentation"><a id="a{{ item.getId }}-1" data-id="{{ item.getId }}" data-type="_blank" class="target clickable" role="menuitem" tabindex="-1" href="#"><i class="fa fa-check i{{ item.getId }}{% if item.getTarget is same as("_blank") %} text-green{% else %} text-white{% endif %}" id="ia{{ item.getId }}-1"></i>_blank</a></li>
      <li role="presentation"><a id="a{{ item.getId }}-2" data-id="{{ item.getId }}" data-type="_self" class="target clickable" role="menuitem" tabindex="-1" href="#"><i class="fa fa-check i{{ item.getId }}{% if item.getTarget is same as("_self") %} text-green{% else %} text-white{% endif %}" id="ia{{ item.getId }}-2"></i>_self</a></li>
      <li role="presentation"><a id="a{{ item.getId }}-3" data-id="{{ item.getId }}" data-type="_parent" class="target clickable" role="menuitem" tabindex="-1" href="#"><i class="fa fa-check i{{ item.getId }}{% if item.getTarget is same as("_parent") %} text-green{% else %} text-white{% endif %}" id="ia{{ item.getId }}-3"></i>_parent</a></li>
      <li role="presentation"><a id="a{{ item.getId }}-4" data-id="{{ item.getId }}" data-type="_top" class="target clickable" role="menuitem" tabindex="-1" href="#"><i class="fa fa-check i{{ item.getId }}{% if item.getTarget is same as("_top") %} text-green{% else %} text-white{% endif %}" id="ia{{ item.getId }}-4"></i>_top</a></li>
    </ul>
    <a title="{% lang noedit menu_item_btn_edit = 'Đổi tiêu đề' %}" data-id="{{ item.getId }}" class="clickable btn-edit-menu btn btn-info"><i class="clickable fa fa-edit"></i></a>
    <a title="{{ LANG.t('menu_item_btn_delete',"Xoá thành phần này") }}" data-title="{{ item.getTitle }}" data-url="{{ MODULE_URL }}delete/{{ item.getId }}" data-toggle="modal" data-target="#modal-confirm" class="clickable btn btn-danger"><i class="clickable fa fa-remove"></i></a>
</div>
