<div id="sticker" class="input-group input-group-xs">
    <span class="input-group-btn">
        <!-- <button name="action_multi_copy" class="btn btn-info" type="button" value="1" title="{{ LANG.t(REQUEST.vs(0) ~ '_button_copy_title', "Sao chép file") }}">
            <i class="fa fa-copy"></i> {{ LANG.t(REQUEST.vs(0) ~ '_button_copy', "Sao chép") }}
        </button> -->
        <button data-type="move" class="btn btn-primary btn-file-multi-update" type="button" title="{% lang file_folder_move_selected = 'Di chuyển file & folder đã chọn' %}">
            <i class="fa fa-mail-forward"></i> {% lang file_folder_move = 'Di chuyển' %}
        </button>
        <button data-type="delete" data-url="{{ MODULE_URL }}multidelete" class="btn btn-danger btn-file-multi-update" type="button" title="{% lang file_folder_delete_selected = 'Xoá file & folder đã chọn' %}">
            <i class="fa fa-remove"></i> {% lang global_delete = 'Xoá' %}</i>
        </button>
    </span>
</div>
