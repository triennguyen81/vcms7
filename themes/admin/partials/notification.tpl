{% if ERRORS %}
<script type="text/javascript">
	notie.alert(3, '{% for error in ERRORS %}<p>{{ error | raw }}</p>{% endfor %}', 5);
</script>
{% endif %}
{% if MESSAGE %}
<script type="text/javascript">
	notie.alert(1, '{{ MESSAGE }}', 5);
</script>
{% endif %}
