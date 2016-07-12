    <label for="attribute_title">{% lang attribute_title_type = 'Kiểu thuộc tính' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
    
    <select class="form-control changetype" name="attribute_id_type"{% if attribute.getId %} disabled="true" {% endif %}>
    {% for row in type %}
      <option value="{{ row.getId }}" {% if attribute.getIdType == row.getId %} selected="selected"{% endif %} >{{ row.getTitle }}</option>
    {% endfor %}
    </select>

