<div id="cate-left"><!--cate left -->
	<ul class="lv1">
	    {% set previousLevel = 0 %} {# khởi tạo level để so sánh #}
	    {% set openUl = 0 %} {# biến để track có bao nhiêu ul được mở #}
	    {% set openLi = 0 %} {# biến để track có bao nhiêu li được mở #}
	    {% for item in cateProducts %}
	        {# menu hiện tại ngang cấp với menu trước, đóng li #}
	        {% if item.getLevel == previousLevel and openLi > 0 %}</li>
	            {% set openLi = openLi-1 %}
	        {% endif %}
	        {# menu hiện tại không ngang cấp, không phải menu con => nhảy cấp #}
	        {% if (item.getLevel < previousLevel) %}
	            {% set jumpLevel = previousLevel-item.getLevel %} {# tính toán số cấp nhảy #}
	            {% for i in 1..jumpLevel %}
	        </li></ul></li>
	                {% set openUl=openUl-1 %}
	                {% set openLi=openLi-2 %}
	            {% endfor %}
	        {% endif %}
	        {# menu hiện tại là menu con của menu trước, mở thêm ul #}
	        {% if item.getLevel == previousLevel+1 %}
	        {% set openUl = openUl+1 %}
	        <ul class="lv{{ openUl+1 }}">
	        {% endif %}
	        <li{{ item.getId == pageCategory.getId ? ' class="active"' }}>
	        	<a href="{{ BASE_URL }}{{ item.getPath }}" title="{{ item.getTitle }}">
	        		<img src="{{ item.getLevel > 0 ? PUBLIC_ASSETS_URL ~ 'img/icon6.png' : listIconsCategories[item.getId].getImageUrl }}">{{ item.getTitle }}
	        	</a>
	        {% set openLi = openLi+1 %}
	        {% set previousLevel = item.getLevel %}
	    {% endfor %}
	    {% if openUl > 0 %}
	        {% for j in 1..openUl %}
	        </li></ul>
	        {% set openLi=openLi-1 %}
	        {% endfor %}
	    {% endif %}
	    {% if openLi %}{% for k in 1..openLi %}</li>{% endfor %}{% endif %}
	</ul><!-- .lv1 -->
</div><!--end cate-->

<div id="special-left"><!--Special-->
	<h3>Sản phẩm nổi bật</h3>
	<div class="special-slick">
	 	{% for item in specials %}
			<div>
				<a href="{{ item.getItemSlug }}" title="{{ item.getTitle }}">
					<img class="img-responsive" src="{{ listFilesSpecials[item.getId].getImageThumbUrl(600, 400, 2) }}" alt="{{ item.getTitle }}">
				</a>
			</div>
		{% endfor %}
	</div>
</div><!--end speacial-->