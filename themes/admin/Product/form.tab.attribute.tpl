{% if SETTING.s(REQUEST.vs(0) ~ '_allow_select_attribute', 1) %}
<div id="product_attributes" class="tab-pane">
	{% set attributeContainer = '#product_attributes' %}
	{% include 'Attribute/form.input.tpl' %}
</div><!-- #product_attributes -->
{% endif %}
