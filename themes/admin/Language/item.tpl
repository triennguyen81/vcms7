<div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang language_group_item = "Chỉnh sửa cho nhóm từ" %}: <b>{{ langgroup }}</b></h3>
        </div>
        <div class="box-body no-padding">
            <table class="table">
                <tr>
                <th style="width: 120px">{% lang language_item_key = "Khoá" %}</th>
                <th>{% lang language_item_value = "Đoạn văn bản" %}</th>
                <th style="width: 40px">{% lang language_item_save = "Lưu" %}</th>
                <th style="width: 40px">{% lang language_item_delete = "Xoá" %}</th>
            </tr>
            {% for langitem in langitems %}<tr id="tr-{{ langitem.getKey }}">
                <td>{{ langitem.getKey }}</td>
                <td><textarea id="li-{{ langitem.getKey }}" class="form-control">{{ langitem.getValue }}</textarea></td>
                <td><button id="btn-{{ langitem.getKey }}" disabled class="btn btn-success btn-save" type="button" value="{{ langitem.getKey }}" title="{% lang noedit language_item_btn_save = "Lưu chỉnh sửa cho khoá này" %}"><i class="fa fa-save"></i></button></td>
                <td><button class="btn btn-danger btn-delete" type="button" value="{{ langitem.getKey }}" title="{% lang noedit language_item_btn_delete = "Xoá khoá này" %}"><i class="fa fa-remove"></i></button></td>
                </tr>
            {% endfor %}
        </table>
        </div>
        <div class="box-footer"></div>
</div>
