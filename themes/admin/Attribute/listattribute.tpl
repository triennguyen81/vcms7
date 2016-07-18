<div class="row">
    {% for row in list %}
    <div class="form-group checkbox col-lg-2 col-md-4">
        <label class="no-padding">
        	<input type="checkbox" value="{{ row.getId }}" name="attribute_id[]"{{ row.getId in listData ? ' checked="checked"' }} class="minimal">
        	{{ row.getTitle }}
        </label>
    </div>
    {% endfor %}
</div>