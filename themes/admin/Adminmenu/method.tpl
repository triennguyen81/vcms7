<li id="0">
    <div class="method">
        <select id="menu-method" class="clickable form-control">
            <option{% if SESSION.get('adminmenu_method') == 'drag' %} selected{% endif %} value="drag">{% lang adminmenu_method_drag = 'Thay đổi vị trí' %}</option>
            <option{% if SESSION.get('adminmenu_method') == 'name' %} selected{% endif %} value="name">{% lang adminmenu_method_name = 'Chỉnh sửa tên' %}</option>
            <option{% if SESSION.get('adminmenu_method') == 'path' %} selected{% endif %} value="path">{% lang adminmenu_method_path = 'Sửa đường dẫn' %}</option>
        </select>
    </div>
</li>
