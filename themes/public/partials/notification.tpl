{% if ERRORS or MESSAGE %}

{% if ERRORS %}
	
	{% for error in ERRORS %}
		<div class="alert alert-danger">
	  		<p>{{ error | raw }}</p>
		</div>		
	{% endfor %}
	
{% endif %}
{% if MESSAGE %}
<div class="alert alert-success">
	<p>{{ MESSAGE | raw }}</p>
</div>
{% endif %}


{% endif %}