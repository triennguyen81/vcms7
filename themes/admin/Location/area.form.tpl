<div class="input-group">
    <input id="input-{{ item.getId }}" type="text" class="clickable form-control" value="{{ item.getTitle }}" />
    <span class="input-group-btn">
        <button type="button" class="clickable btn-cancel btn btn-default btn-flat" data-id="{{ item.getId }}"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</button>
        <button type="button" class="clickable btn-save btn btn-info btn-flat" data-id="{{ item.getId }}"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>
    </span>
</div>
