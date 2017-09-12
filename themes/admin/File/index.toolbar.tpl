<div id="sticker" class="input-group input-group-xs">
    <span class="input-group-btn">
        <!-- <button name="action_multi_copy" class="btn btn-info" type="button" value="1" title="{{ LANG.t(REQUEST.vs(0) ~ '_button_copy_title', "Sao chép file") }}">
            <i class="fa fa-copy"></i> {{ LANG.t(REQUEST.vs(0) ~ '_button_copy', "Sao chép") }}
        </button>
        <button name="action_multi_move" class="btn btn-primary" type="button" value="1" title="{{ LANG.t(REQUEST.vs(0) ~ '_button_move_title', "Di chuyển file") }}">
            <i class="fa fa-cut"></i> {{ LANG.t(REQUEST.vs(0) ~ '_button_move', "Di chuyển") }}
        </button> -->
        <button data-type="delete" data-url="{{ MODULE_URL }}multidelete" id="btn-delete-multi-folder" name="action_multi_delete_folder" class="btn btn-danger btn-file-multi-update" type="button" title="{% lang file_folder_delete_selected = 'Xoá folder đã chọn' %}">
            <i class="fa fa-remove"></i> {% lang global_delete = 'Xoá' %}</i>
        </button>
    </span>
</div>
