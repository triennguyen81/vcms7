{% if BREADCRUMB is not empty %}
<div class="breacrumbs">
	<div class="container">
		<div class="clear20 show768"></div>
		<div class="breacrumb">
			<ul>
			{% for nav in BREADCRUMB %}
				<li>
				    {% if loop.first %}
				        <a href="{{ BASE_URL }}" title="Trang chủ" class="bre-first">
				        	<img src="{{ PUBLIC_ASSETS_URL }}images/home.png">
				        </a>
				    {% else %}
			        	<a{{ nav.path is not empty ? ' href=' ~  BASE_URL ~ nav.path }} title="{{ nav.title }}">
			            	{{ nav.title }}
			        	</a>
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