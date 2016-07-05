<select name="{{ fieldName }}[]" class="form-control select2" multiple id="{{ fieldName }}">
    {% for row in labels %}
    <option value="{{ row.getId }}">{{ row.getLabelTitle(0,'') }}</option>
    {% endfor %}
</select>
