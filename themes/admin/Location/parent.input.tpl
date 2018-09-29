<div class="form-group">
    <label>{% lang location_input_address = 'Địa chỉ' %}</label>
    <input value="{{ location.getAddress }}" name="location[address]" type="text" class="form-control" />
    <p class="help-block">{% lang location_input_address_help = 'Nhập vào số nhà và tên đường. Ví dụ: Số 25 Đường 23 - Phạm Văn Đồng.' %}</p>
</div>
<div class="form-group">
    <label>{% lang location_input_parent_id = 'Khu vực - Địa điểm' %}</label>
    <select class="form-control" id="location-parent-id" name="location[area_id]">
        {% if location.hasParents %}
            {% set areas = location.parents|reverse %}
            {% for area in areas %}
            <option value="{{ area.getId }}"{% if loop.first %} selected{% endif %}>
            {{ area.getTitle }}{% for parentArea in areas|slice(loop.index) %}, {{ parentArea.getTitle }}{% endfor %}
            </option>
            {% endfor %}
        {% endif %}
    </select>
    <p class="help-block">{% lang location_input_parent_help = 'Nhập vào tên khu vực (Tỉnh thành, quận huyện...) và chọn từ danh sách gợi ý.' %}</p>
</div>
