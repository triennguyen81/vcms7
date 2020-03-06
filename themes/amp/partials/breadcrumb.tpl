{% if BREADCRUMB is not empty %}
<nav aria-label="breadcrumb" class="container">
	<ol class="breadcrumb bg-transparent pl-0">
	{% for nav in BREADCRUMB %}
		{% if loop.first %}
		<li class="breadcrumb-item"><a href="{{ ROOT_URL }}{{ nav.path }}" title="Trang chủ"><i class="fa fa-home"></i> Trang chủ</a></li>
		{% elseif not loop.last %}
		<li class="breadcrumb-item"><a href="{{ ROOT_URL }}{{ nav.path }}" title="{{ nav.title }}">{{ nav.title }}</a></li>
		{% else %}<li class="breadcrumb-item active" aria-current="page">{{ nav.title }}</li>{% endif %}
	{% endfor %}
	</ol>
</nav>
{% endif %}
