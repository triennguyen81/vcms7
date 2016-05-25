<section id="title-bread">
    <img class="bgban img-responsive" src="{{PUBLIC_ASSETS_URL}}img/bg-bottomslide.png"/>
    <div class="clearfix"></div>
    <div class="container">
        <div id="title">
            <h2>{{ TITLE }}</h2>
        </div>
    </div>
</section>
<section id="breadcrum">
	<div class="container">
		<ul>
		<li><a href="/"><i style="font-size:18px" class="fa fa-home"></i></a></li><li class="line">|</li>
			{% for nav in BREADCRUMB %}
			<li{% if loop.last %} class="active"{% endif %}>
			    {% if nav.path %}
			        <a href="{{ BASE_URL }}{{ nav.path }}" title="{{ nav.title }}">
			            {% if nav.icon %}<i class="fa fa-{{ nav.icon }}"></i>{% endif %}
			            {{ nav.title }}
			        </a>
			    {% else %}
			        {% if nav.icon %}<i class="fa fa-{{ nav.icon }}"></i>{% endif %}
			        {{ nav.title }}
			    {% endif %}
			</li>
			<li class="line">|</li>
			{% endfor %}
		</ul>
	</div>
</section>
