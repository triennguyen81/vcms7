{% if SETTING.s(REQUEST.vs(0) ~ '_allow_select_attribute', 1) %}
<div id="shipping-attributes" class="tab-pane">
	{% include 'Attribute/form.input.tpl' %}
</div><!-- #product_attributes -->
{% endif %}
