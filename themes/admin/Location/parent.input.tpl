<div class="form-group">
    <label>{% lang location_input_address = "Địa chỉ" %}</label>
    <input value="{{ location.getAddress }}" name="location[address]" type="text" class="form-control" />
    <p class="help-block">{% lang location_input_address_help = "Nhập vào số nhà và tên đường. Ví dụ: Số 25 Đường 23 - Phạm Văn Đồng."%}</p>
</div>
<div class="form-group">
    <label>{% lang location_input_parent_id = "Khu vực - Địa điểm" %}</label>
    <select class="form-control" id="location-parent-id" name="location[area_id]">
        {% if location.hasParents %}
        <option value="{{ area.getId }}">
            {% for area in location.parents|reverse%}{{ area.getTitle }}{% if not loop.last %}, {% endif %}{% endfor %}
        </option>
        {% endif %}
    </select>
    <p class="help-block">{% lang location_input_parent_help = "Nhập vào tên khu vực (Tỉnh thành, quận huyện...) và chọn từ danh sách gợi ý."%}</p>
</div>
