<nav id="main-partner" class="">
	<div class="owl-carousel owl-theme" id="owl-main-partner">
			{% for partner in partnerImg %}
		<div class="item">
			<div class="img-partner">
				<img src="{{ partner.getImageThumbUrl(90,60) }}" alt="">
			</div>
		</div>
		{% endfor %}
		
	</div>
</nav><!-- #min-menu-page -->
