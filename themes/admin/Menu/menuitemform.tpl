<div class="input-group">
    <input id="input-{{ menuitem.getId }}" type="text" class="clickable form-control" value="{{ menuitem.getTitle }}" name="title" />
    <span class="input-group-btn">
        <button type="button" class="clickable btn-save btn btn-info btn-flat" data-id="{{ menuitem.getId }}">{{ LANG.t('menu_item_btn_save',"Lưu") }}</button>
        <button type="button" class="clickable btn-cancel btn btn-default btn-flat" data-id="{{ menuitem.getId }}">{{ LANG.t('menu_item_btn_cancel',"Bỏ qua") }}</button>
    </span>
</div>
{% include 'Menu/menuitemform_js.tpl' %}
