{% if BREADCRUMB is not empty %}
<div class="breacrumbs">
	<div class="container">
		<div class="clear20"></div>
		<div class="breacrumb">
			<ul>
			{% for nav in BREADCRUMB %}
				<li>
				    {% if loop.first %}
				        <a href="{{ nav.path }}" title="Trang chủ" class="bre-first">
				        	<img src="{{ PUBLIC_ASSETS_URL }}images/home.png">
				        </a>
				    {% else %}
				    	{% if not loop.last and nav.path %}
			        		<a href={{ BASE_URL ~ nav.path }} title="{{ nav.title }}">
			        	{% endif %}
			            	{{ nav.title }}
			        	{% if not loop.last and nav.path %}
			        		</a>
			        	{% endif %}
				    {% endif %}
				</li>
				{% if not loop.last %}
					<li>></li>
				{% endif %}
			{% endfor %}
			</ul>
		</div><!-- .breacrumb -->
		<div class="clear10"></div>
		<div class="line-bot-head"></div>
	</div><!-- .container -->
</div><!-- .breacrumbs -->
{% endif %}