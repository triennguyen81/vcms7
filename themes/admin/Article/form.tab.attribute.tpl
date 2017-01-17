{% if SETTING.s(REQUEST.vs(0) ~ '_allow_select_attribute', 0) %}
<div id="article-attributes" class="tab-pane">
	{% include 'Attribute/form.input.tpl' %}
</div><!-- #product_attributes -->
{% endif %}
