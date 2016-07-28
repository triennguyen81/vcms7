<div class="banner-slider">
    <div class="swiper-container">
        <div class="swiper-wrapper">
            {% for item in listBanner %}
	            {% if item.getTitle == REQUEST.vs(0) %}				 	
						{% for img in item.listFiles %}
    						<div class="swiper-slide">
    	                    	<img src="{{ img.getImageUrl }}">
    	                    </div>
						{% endfor %}
	            {% endif %}
		    {% endfor %}
        </div>
        <!-- Add Pagination -->
        <div class="swiper-pagination swiper-pagination-white"></div>
        <!-- Add Arrows -->
        <div class="swiper-button-next swiper-button-white"></div>
        <div class="swiper-button-prev swiper-button-white"></div>
    </div>
    <img class="bottom-bn" src="{{ PUBLIC_ASSETS_URL }}/img/vien.png">
</div>