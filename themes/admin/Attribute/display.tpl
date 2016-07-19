<div id="item-attribute">
{% if item is defined %}
    <h4>
    	<a href="#" id="addItems" onclick="addItems()" title="{% lang attribute_add_value = 'Thêm giá trị' %}">
    		{% lang attribute_add_value = 'Thêm giá trị' %}
    	</a>
    </h4>
    <div id="list_items">
        {% for row in item %}
            <div class="form-group">
                <p class="input-group">
                    <span class="input-group-btn">
                        <a href="#" class="btn btn-danger ajax_remove_item" data-item-id="{{ row.getId }}">
                            <i class="fa fa-close"></i>
                        </a>
                    </span>
                    <input type="text" class="form-control attribute_item" name="items[]" value="{{ row.getTitle }}" data-item-id="{{ row.getId }}" />
                </p>
            {% if listType[attribute.getType] == 'color' %}
                <p class="input-group attribute-colorpicker">
                    <span class="input-group-addon"><i></i></span>
                    <input type="text" class="form-control attribute_color" value="{{ row.getValue }}" data-item-id="{{ row.getId }}">
                </p><!-- .input-group -->
            {% endif %}
			</div>
        {% endfor %}
    </div>
{% endif %}
</div>