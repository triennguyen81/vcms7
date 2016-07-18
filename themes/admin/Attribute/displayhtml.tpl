<input type="text" hidden="hidden" name="group" value="{{ idgroup }}">
<div class="form-group">
	{% for item in html %}
	{{ item | raw }}
	{% endfor %}
</div>