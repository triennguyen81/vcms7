<div class="row">
    {% for row in list %}
    <div class="form-group col-md-4">
        <label class="checkbox-inline"><input {% if row.getId in listData %} checked="checked" {% endif %} type="checkbox" value="{{ row.getId }}" name="attribute_id[]">{{ row.getTitle }}</label>
    </div>
    {% endfor %}
</div>