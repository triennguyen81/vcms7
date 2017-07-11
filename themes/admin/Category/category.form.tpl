<div class="input-group">
    <input id="input-{{ item.getId }}" type="text" class="clickable form-control" value="{{ item.getTitle }}" />
    <span class="input-group-btn">
        <button type="button" class="clickable btn-save btn btn-info btn-flat" data-id="{{ item.getId }}">{% lang menu_item_btn_save = 'Lưu' %}</button>
        <button type="button" class="clickable btn-cancel btn btn-default btn-flat" data-id="{{ item.getId }}">{% lang menu_item_btn_cancel = 'Bỏ qua' %}</button>
    </span>
</div>
{% include 'Category/category.form.js.tpl' %}
