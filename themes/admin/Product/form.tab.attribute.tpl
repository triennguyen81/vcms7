{% if SETTING.s(REQUEST.vs(0) ~ '_allow_select_attribute', 1) %}
<div id="product_attributes" class="tab-pane">
	<div class="row">
		<div class="form-group col-md-4">
			<label>{% lang product_select_attribute_set = 'Chọn nhóm thuộc tính' %}</label>
			<select id="select-product-attribute" class="form-control">
				<option value="">------</option>
				{% for set in attributeSets %}
					<option value="{{ set.getId }}">
						{{ set.getTitle }}
					</option>
				{% endfor %}
			</select>
		</div>
	</div>
	<div id="list-product-attributes">
    	{% include 'Attribute/list.tpl' %}
    </div>
</div><!-- #product_attributes -->
{% endif %}
