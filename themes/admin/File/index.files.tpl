{% for file in files %}
    <tr>
        <td>
            <input name="chk_file_ids[]" class="chk-file minimal" type="checkbox" value="{{ file.getId }}" />
        </td>
        <td>
            {% if file.getExtension in fileIcon|keys %}
                <i class="fa fa-file-{{ fileIcon[file.getExtension] }}-o fa-5x" aria-hidden="true" ></i>
            {% elseif file.getExtension in ['ico'] %}
                <img src="{{ file.getURL }}" alt="{{ file.getName }}" class="thumbnail" />
            {% else %}
                <a href="{{ file.getURL }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ file.getFileName }}" title="{% lang file_view_image = 'Xem hình đầy đủ' %}">
                    <img src="{{ ADMIN_THEME_URL }}assets/img/ajax-loader.gif" data-src="{{ file.getURL }}" alt="{{ file.getName }}" class="thumbnail lazyload" style="max-width:100px" />
                </a>
            {% endif %}
        </td>
        <td>
            <p style="word-wrap: break-word; width: 300px;"><a href="#" title="{% lang noedit file_title_edit_hint = 'Bấm vào đây để chỉnh sửa tiêu đề' %}" data-name="title" class="editable-text" data-type="text" data-pk="{{ file.getId }}" data-value="{{ file.getTitle }}" data-url="{{ MODULE_URL }}updateField">{{ file.getTitle }}</a></p>
            <input type="text" class="form-control" value="{{ file.getURL }}"></td>
        <td>{{ file.getExtension }}</td>
        <td>{{ file.getSizeFormatBytes }}</td>
        <td>{{ file.createdAt.format('d/m/Y') }}</td>
        <td class="btn-group btn-group-xs">
            <a href="{{ file.getUrl }}" class="btn btn-primary">
                <i class="fa fa-download">&nbsp;</i>
            </a>
            {% if CALL_FROM == 'rte' %}
                <a href="#" class="btn btn-warning apply_img" title="{{ LANG.t(REQUEST.vs(0) ~ '_button_select_title', "Chọn file") }}" data-img-url="{{ file.getImageUrl }}">
                    <i class="fa fa-check"></i>
                </a>
            {% endif %}
            {% hasperm 'file/delete' %}<a href="#" class="btn btn-danger" data-target="#modal-confirm" data-toggle="modal" data-url="{{ MODULE_URL }}delete/{{ file.getId }}" title="{% lang file_delete_title = 'Xoá file này' %}" data-confirm-title="{% lang file_delete_confirm_title = 'Bạn có chắc muốn xoá file này' %}">
            <i class="fa fa-close"></i></a>{% endperm %}
        </td>
    </tr>
{% endfor %}
