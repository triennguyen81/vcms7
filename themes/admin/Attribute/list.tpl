{% for attr in listAttributes %}
<div class="form-group">
	<label>
		{{ attr.getTitle }}
	</label>
	{% if listAttributeTypes[attr.getType] == 'text' %}
		<input type="text" name="" class="form-control">
	{% endif %}

	{% if listAttributeTypes[attr.getType] == 'textarea' %}
		<textarea class="form-control"></textarea>
	{% endif %}

	{% if listAttributeTypes[attr.getType] == 'wysiwyg' %}
		<textarea class="form-control vcms-rte"></textarea>
	{% endif %}

	{% if listAttributeTypes[attr.getType] == 'list' %}
		<select name="" class="form-control">
		{% for item in attr.getListItems %}
			<option value="{{ item.getId }}">
				{{ item.getTitle }}
			</option>
		{% endfor %}
		</select>
	{% endif %}

	{% if listAttributeTypes[attr.getType] == 'radio' %}
		{% for item in attr.getListItems %}
			<div class="radio"{{ loop.first ? ' style="margin-top:0"' }}>
	            <label class="no-padding">
	                <input type="radio" name="" value="{{ item.getId }}" class="minimal" />
	                {{ item.getTitle }}
	            </label>
	        </div>
        {% endfor %}
	{% endif %}

	{% if listAttributeTypes[attr.getType] == 'checkbox' %}
		{% for item in attr.getListItems %}
			<div class="checkbox"{{ loop.first ? ' style="margin-top:0"' }}>
	            <label class="no-padding">
	                <input type="checkbox" name="" value="{{ item.getId }}" class="minimal" />
	                {{ item.getTitle }}
	            </label>
	        </div>
        {% endfor %}
	{% endif %}

	{% if listAttributeTypes[attr.getType] == 'color' %}
		{% for item in attr.getListItems %}
			<div class="row">
				<div class="col-md-3">
					<p class="input-group attribute-colorpicker">
						<span class="input-group-addon">{{ item.getTitle }}</span>
						<span class="input-group-addon"><i></i></span>
						<input type="text" class="form-control">
					</p>
				</div>
			</div>
	    {% endfor %}
	{% endif %}
</div>
{% endfor %}