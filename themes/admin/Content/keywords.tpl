{% for keyword in keywords %}
<option value="{{ keyword.getId }}">{{ keyword.getKeyword }}</option>
{% endfor %}
