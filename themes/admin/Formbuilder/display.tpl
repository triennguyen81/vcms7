<style type="text/css">
.item-image .thumbnail {
    margin-bottom: 5px;
}
</style>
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
            {% if listType[attribute.getType] == 'image' %}
                <div id="frm_attr_item_{{ row.getId }}" class="item-image">
                    {% if row.getValue %}
                        <div class="thumbnail">
                            <img src="{{ row.getValue }}" class="img-responsive">
                        </div>
                    {% endif %}
                    <div class="input-group">
                        <span class="input-group-btn">
                            <a href="{{ REQUEST.r }}file/index/&call-from=setting&type=image&setting=attr_item_{{ row.getId }}&limit=1" class="btn btn-default" data-popup="vsbox" data-type="iframe" data-title="{% lang noedit file_list = 'Danh sách file' %}" title="{% lang noedit file_list = 'Danh sách file' %}">
                                <i class="fa fa-file"></i>
                            </a>
                        </span>
                        <input id="attr_item_{{ row.getId }}" type="text" value="{{ row.getValue }}" data-item-id="{{ row.getId }}" class="form-control attribute-img-item">
                    </div>
                </div>
            {% endif %}
			</div>
        {% endfor %}
    </div>
{% endif %}
</div>