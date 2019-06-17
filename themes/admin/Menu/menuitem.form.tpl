<form id="frm-menu-item-{{ menuItem.getId }}" action="{{ MODULE_URL }}edititem" method="post">
    <input type="hidden" name="menu_id" value="{{ menuItem.getId }}" />
    <div class="form-group">
        <label>{% lang menu_title = 'Tiêu đề' %}</label>
        <input type="text" class="clickable form-control" value="{{ menuItem.getTitle }}" name="title" />
        {% if menuItem.getObjectType == 'CustomLink' %}<label>{% lang menu_url = 'Đường dẫn' %}</label>
        <input name="url" type="text" class="clickable form-control" value="{{ menuItem.object.getUrl }}" />
        {% elseif menuItem.getObjectType == 'Category' %}
        <label>{% lang menu_category = 'Danh mục' %}</label>
        <select name="object_id" class="clickable menu-select-category" style="width: 100%">
            <option value="{{ menuItem.object.getId }}">{{ menuItem.object.getTitle }}</option>
        </select>
        {% elseif menuItem.getObjectType == 'Article' %}
        <label>{% lang menu_article = 'Bài viết' %}</label>
        <select name="object_id" class="clickable menu-select-article" style="width: 100%">
            <option value="{{ menuItem.object.getId }}">{{ menuItem.object.getTitle }}</option>
        </select>
        {% endif %}
    </div>
    <div class="input-group">
        <span class="input-group-btn">
            <button type="button" class="clickable btn-save-menu-title btn btn-info btn-flat" data-id="{{ menuItem.getId }}">{% lang global_btn_save = 'Lưu' %}</button>
            <button type="button" class="clickable btn-cancel-menu-title btn btn-default btn-flat" data-id="{{ menuItem.getId }}">{% lang global_btn_cancel = 'Bỏ qua' %}</button>
        </span>
    </div>
</form>
{% include 'Menu/menuitem.form.js.tpl' %}
