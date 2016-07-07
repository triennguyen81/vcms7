{% if ERRORS or MESSAGE %}
<script type="text/javascript">
$(document).ready(function(){
{% if ERRORS %}
	var ErrorMsg = '';
	{% for error in ERRORS %}
		ErrorMsg = ErrorMsg + '{{ error | raw }}';
	{% endfor %}

	swal('{% lang global_error = "Lỗi!" %}', ErrorMsg, 'error');
{% endif %}
{% if MESSAGE %}
	swal('{{ MESSAGETITLE }}', '{{ MESSAGE | raw }}', 'success');
{% endif %}
});
</script>
{% endif %}