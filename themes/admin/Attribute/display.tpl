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
            	<div class="input-group">
	            	<span class="input-group-btn">
	            		<a href="#" class="btn btn-danger remove_item"><i class="fa fa-close"></i></a>
	            	</span>
	            	<input type="text" class="form-control attribute_item" name="fieldlist_item[]" value="{{ row.getTitle }}" />
	            </div>
			</div>
        {% endfor %}
    </div>
{% endif %}
</div>