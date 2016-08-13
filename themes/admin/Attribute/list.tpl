<div class="row">
{% for attr in listAttributes %}
<div class="form-group col-md-6">
	<label>
		{{ attr.getTitle }}
	</label>
	{% if listAttributeTypes[attr.getType] == 'text' %}
		<input type="text" name="attribute_{{ attr.getId }}" class="form-control" value="{{ listAttributeValues[attr.getId] }}">
	{% endif %}

	{% if listAttributeTypes[attr.getType] == 'textarea' %}
		<textarea name="attribute_{{ attr.getId }}" class="form-control">{{ listAttributeValues[attr.getId] }}</textarea>
	{% endif %}

	{% if listAttributeTypes[attr.getType] == 'wysiwyg' %}
		<textarea name="attribute_{{ attr.getId }}" class="form-control vcms-rte">{{ listAttributeValues[attr.getId] }}</textarea>
	{% endif %}

	{% if listAttributeTypes[attr.getType] == 'list' %}
		<select name="attribute_{{ attr.getId }}" class="form-control">
		{% for item in attr.getListItems %}
			<option value="{{ item.getTitle }}"{{ listAttributeValues[attr.getId] == item.getTitle ? ' selected="selected"' }}>
				{{ item.getTitle }}
			</option>
		{% endfor %}
		</select>
	{% endif %}

	{% if listAttributeTypes[attr.getType] == 'radio' %}
		{% for item in attr.getListItems %}
			<div class="radio"{{ loop.first ? ' style="margin-top:0"' }}>
	            <label class="no-padding">
	                <input type="radio" name="attribute_{{ attr.getId }}" value="{{ item.getTitle }}" class="minimal"{{ listAttributeValues[attr.getId] == item.getTitle ? ' checked="checked"' }} />
	                {{ item.getTitle }}
	            </label>
	        </div>
        {% endfor %}
	{% endif %}

	{% if listAttributeTypes[attr.getType] == 'checkbox' %}
		{% for item in attr.getListItems %}
			<div class="checkbox"{{ loop.first ? ' style="margin-top:0"' }}>
	            <label class="no-padding">
	                <input type="checkbox" name="attribute_{{ attr.getId }}[]" value="{{ item.getId }}" class="minimal"{{ item.getId in listAttributeItems ? ' checked="checked"' }} />
	                {{ item.getTitle }}
	            </label>
	        </div>
        {% endfor %}
	{% endif %}

	{% if listAttributeTypes[attr.getType] == 'color' %}
		{% for item in attr.getListItems %}
			<div class="checkbox"{{ loop.first ? ' style="margin-top:0"' }}>
	            <label class="no-padding">
	                <input type="checkbox" name="attribute_{{ attr.getId }}[]" value="{{ item.getId }}" class="minimal"{{ item.getId in listAttributeItems ? ' checked="checked"' }} />
	                <span class="badge" style="background:{{ item.getValue }}">&nbsp;</span>
	                {{ item.getTitle }}
	            </label>
	        </div>
	    {% endfor %}
	{% endif %}
</div>
{{ loop.index % 2 ? '' : '<div class="clearfix"></div>' }}
{% endfor %}
</div>
<input type="hidden" name="attribute_group_selected" value="{{ attributeGroupSelected }}">