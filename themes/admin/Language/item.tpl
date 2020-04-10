<div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang language_group_item = 'Chỉnh sửa cho nhóm từ' %}: <b>{{ langgroup }}</b></h3>
        </div>
        <div class="box-body no-padding">
            <table class="table">
                <tr>
                <th style="width: 120px">{% lang language_item_key = 'Khoá' %}</th>
                <th>{% lang language_item_value = 'Đoạn văn bản' %}</th>
                <th style="width: 40px">{% lang language_item_save = 'Lưu' %}</th>
                <th style="width: 40px">{% lang language_item_delete = 'Xoá' %}</th>
            </tr>
            {% for langItem in langItems %}
            <tr id="tr-{{ langItem.getId }}">
                <td>{{ langItem.getKey }}</td>
                <td><textarea id="lang-item-{{ langItem.getId }}" tabindex="{{ loop.index }}" data-id="{{ langItem.getId }}" data-language-id="{{ language.getId }}" data-btn-save="#btn-save-{{ langItem.getId }}" class="form-control">{{ langItem.getValue }}</textarea></td>
                <td><button id="btn-save-{{ langItem.getId }}" data-target="#lang-item-{{ langItem.getId }}" disabled class="btn btn-success btn-save" type="button" value="{{ langItem.getKey }}" title="{% lang noedit language_item_btn_save = 'Lưu chỉnh sửa cho khoá này' %}"><i class="fa fa-save"></i></button></td>
                <td>{% if langItem.isTranslated %}<button data-id="{{ langItem.getId }}" class="btn btn-danger btn-delete" type="button" title="{% lang noedit language_item_btn_delete = 'Xoá khoá này' %}"><i class="fa fa-remove"></i></button>{% endif %}</td>
            </tr>
            {% endfor %}
        </table>
        </div>
        <div class="box-footer"></div>
</div>
