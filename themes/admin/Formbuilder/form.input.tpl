<div class="row">
    {% if attributeSets|length > 1 %}
    <div class="form-group col-md-6">
        <label>{% lang product_select_attribute_set = 'Chọn nhóm thuộc tính' %}</label>
        <select name="attribute_group_select" id="select-attribute-group" class="form-control vs-select" style="width: 100%">
            <option value="">------</option>
            {% for set in attributeSets %}
                <option{{ attributeGroupSelected==set.getId?' selected':''}} value="{{ set.getId }}">
                    {{ set.getTitle }}
                </option>
            {% endfor %}
        </select>
        <p class="help-block">{% lang attribute_choose_group_help = 'Vui lòng kiểm tra và chọn kỹ nhóm thuộc tính. Sau khi lưu, bạn không thể chọn lại nhóm thuộc tính khác.' %}</p>
    </div>
    {% elseif attributeSets|length == 1 %}
    <div class="col-md-12"><h5>Nhóm thuộc tính: <label>{{ (attributeSets|first).getTitle }}</label> <input type="hidden" name="attribute_group_select" value="{{ (attributeSets|first).getId }}" /></h5></div>
    {% else %}
    <div class="col-md-12"><h5>Nhóm thuộc tính: <label>{{ attributeGroup.getTitle }}</label> <a data-id="{{ attributeGroup.getId }}" href="#" class="unplug-group" title="{% lang noedit attribute_unplug_group = 'Gỡ bỏ toàn bộ nhóm vào thuộc tính' %}"><i class="text-red fa fa-remove"></i></a></h5></div>
    {% endif %}
</div>
<div id="list-attributes">
    {% include 'Attribute/form.input.items.tpl' %}
</div>
