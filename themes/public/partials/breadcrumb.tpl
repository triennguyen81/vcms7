{% if BREADCRUMB is not empty %}
<nav class="bg-gray" aria-label="breadcrumb">
	<ol class="breadcrumb bg-gray container mb-0">
	{% for nav in BREADCRUMB %}
	    {% if loop.first %}
        <li class="breadcrumb-item"><a href="{{ nav.path }}" title="{% lang global_homepage = 'Trang chủ' %}"><i class="fa fa-home"></i> {% lang global_homepage = 'Trang chủ' %}</a></li>
	    {% elseif not loop.last %}
		<li class="breadcrumb-item"><a href="{{ nav.path }}" title="{{ nav.title }}">{{ nav.title }}</a></li>
		{% else %}
		<li class="breadcrumb-item active" aria-current="page">{{ nav.title }}</li>
		{% endif %}
	{% endfor %}
	</ol>
</nav>
{% endif %}