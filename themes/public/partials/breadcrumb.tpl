{% if BREADCRUMB is not empty %}
	<nav>
	{% for nav in BREADCRUMB %}
	    {% if loop.first %}
        <a href="{{ nav.path }}" title="Trang chủ" class="bre-first"><i class="fa fa-home"></i> Trang chủ</a>
	    {% elseif not loop.last %}
		<a href="{{ nav.path }}" title="{{ nav.title }}">{{ nav.title }}</a>
		{% else %}{{ nav.title }}{% endif %}
		{% if not loop.last %}&gt;{% endif %}
	{% endfor %}
	</nav>
{% endif %}
