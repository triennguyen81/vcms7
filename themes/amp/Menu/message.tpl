<div class="menu-message">
    <div class="alert alert-warning alert-dismissible">
        {% lang menu_empty_message = "Menu <b>%s</b> chưa được thêm hạng mục nào. <a target=\"_blank\" href=\"%s\"><b>Click vào đây</b></a> để thêm."
menu.getTitle constant('BASE_ADMIN_URL')~"?vs=menu/choose/"~menu.getId %}
    </div>
</div>
