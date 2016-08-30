<style type="text/css">
.item-image, .item-doc, .item-video {
	margin-bottom: 15px
}
.item-image .thumbnail, .item-video iframe, .item-video video {
	margin-bottom: 5px;
}
</style>
<div class="row">
{% for attr in listAttributes %}
<div class="form-group col-md-6">
	<label>{{ attr.getTitle }}</label>

	{% if listAttributeTypes[attr.getType] == 'text' %}
		<input type="text" name="attribute_{{ attr.getId }}" class="form-control" value="{{ listAttributeValues[attr.getId] }}">
	{% endif %}

	{% if listAttributeTypes[attr.getType] == 'textarea' %}
		<textarea name="attribute_{{ attr.getId }}" class="form-control">{{ listAttributeValues[attr.getId] }}</textarea>
	{% endif %}

	{% if listAttributeTypes[attr.getType] == 'rte' %}
		<textarea name="attribute_{{ attr.getId }}" class="form-control vcms-rte">{{ listAttributeValues[attr.getId] }}</textarea>
	{% endif %}

	{% if listAttributeTypes[attr.getType] == 'boolean' %}
		<div class="radio" style="margin-top:0">
            <label class="no-padding">
                <input type="radio" name="attribute_{{ attr.getId }}" value="1" class="minimal"{{ listAttributeValues[attr.getId] is defined and listAttributeValues[attr.getId] ? ' checked="checked"' }} />
                {% lang global_yes = 'Có' %}
            </label>
        </div>
        <div class="radio">
            <label class="no-padding">
                <input type="radio" name="attribute_{{ attr.getId }}" value="0" class="minimal"{{ listAttributeValues[attr.getId] is defined and not listAttributeValues[attr.getId] ? ' checked="checked"' }} />
                {% lang global_no = 'Không' %}
            </label>
        </div>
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

	{% if listAttributeTypes[attr.getType] == 'image' %}
		{% for item in attr.getListItems %}
			{% if item.getValue is empty %}
				<div class="item-image">
					{% if listAttributeItemValues[item.getId] %}
		                <div class="thumbnail">
		                    <img src="{{ listAttributeItemValues[item.getId] }}" class="img-responsive">
		                </div>
		            {% endif %}
			        <div class="input-group">
			        	<span class="input-group-addon">{{ item.getTitle }}</span>
		                <input id="attr_item_{{ item.getId }}" type="text" name="attribute_item_{{ item.getId }}" value="{{ listAttributeItemValues[item.getId] }}" class="form-control">
		                <span class="input-group-btn">
		                    <a href="{{ REQUEST.r }}file/index/&call-from=setting&type=image&setting=attr_item_{{ item.getId }}&limit=1" class="btn btn-default" data-popup="vsbox" data-type="iframe" data-title="{% lang noedit file_list = 'Danh sách file' %}" title="{% lang noedit file_list = 'Danh sách file' %}">
		                        <i class="fa fa-file"></i>
		                    </a>
		                </span>
		            </div>
		        </div>
		        <input type="hidden" name="attribute_{{ attr.getId }}[]" value="{{ item.getId }}">
			{% else %}
				<div class="checkbox"{{ loop.first ? ' style="margin-top:0"' }}>
		            <label class="no-padding">
		                <input type="checkbox" name="attribute_{{ attr.getId }}[]" value="{{ item.getId }}" class="minimal"{{ item.getId in listAttributeItems ? ' checked="checked"' }} />
		                {{ item.getTitle }}
		            </label>
		        </div>
			{% endif %}
        {% endfor %}
	{% endif %}

	{% if listAttributeTypes[attr.getType] == 'doc' %}
		{% for item in attr.getListItems %}
			<div class="item-doc">
		        <div class="input-group">
		        	<span class="input-group-addon">{{ item.getTitle }}</span>
	                <input id="attr_item_{{ item.getId }}" type="text" name="attribute_item_{{ item.getId }}" value="{{ listAttributeItemValues[item.getId] }}" class="form-control">
	                <span class="input-group-btn">
	                    <a href="{{ REQUEST.r }}file/index/&call-from=setting&type=doc&setting=attr_item_{{ item.getId }}&limit=1" class="btn btn-default" data-popup="vsbox" data-type="iframe" data-title="{% lang noedit file_list = 'Danh sách file' %}" title="{% lang noedit file_list = 'Danh sách file' %}">
	                        <i class="fa fa-file"></i>
	                    </a>
	                </span>
	            </div>
	        </div>
	        <input type="hidden" name="attribute_{{ attr.getId }}[]" value="{{ item.getId }}">
        {% endfor %}
	{% endif %}

	{% if listAttributeTypes[attr.getType] == 'video' %}
		{% for item in attr.getListItems %}
			<div class="item-video">
				{% if listAttributeItemValues[item.getId] %}
	                {% if 'youtube' in listAttributeItemValues[item.getId] %}
                        <iframe src="https://www.youtube.com/embed/{{ STRING.getLast(listAttributeItemValues[item.getId], '=') }}" frameborder="0" allowfullscreen></iframe>
                    {% else %}
                        <video controls>
                            <source src="{{ listAttributeItemValues[item.getId] }}" type="video/{{ STRING.getLast(listAttributeItemValues[item.getId], '.') }}">
                            {% lang banner_browser_not_support = 'Trình duyệt của bạn không hỗ trợ HTML video.' %}
                        </video>
                    {% endif %}
	            {% endif %}
		        <div class="input-group">
		        	<span class="input-group-addon">{{ item.getTitle }}</span>
	                <input id="attr_item_{{ item.getId }}" type="text" name="attribute_item_{{ item.getId }}" value="{{ listAttributeItemValues[item.getId] }}" class="form-control">
	                <span class="input-group-btn">
	                    <a href="{{ REQUEST.r }}file/index/&call-from=setting&type=video&setting=attr_item_{{ item.getId }}&limit=1" class="btn btn-default" data-popup="vsbox" data-type="iframe" data-title="{% lang noedit file_list = 'Danh sách file' %}" title="{% lang noedit file_list = 'Danh sách file' %}">
	                        <i class="fa fa-file"></i>
	                    </a>
	                </span>
	            </div>
	        </div>
	        <input type="hidden" name="attribute_{{ attr.getId }}[]" value="{{ item.getId }}">
        {% endfor %}
	{% endif %}
</div>
{{ loop.index % 2 ? '' : '<div class="clearfix"></div>' }}
{% endfor %}
</div>
<input type="hidden" name="attribute_group_selected" value="{{ attributeGroupSelected }}">