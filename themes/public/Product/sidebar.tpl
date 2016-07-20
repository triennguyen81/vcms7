<div class="rsidebar span_1_of_left">
	<h3 class="cate">{% lang global_category = 'Danh mục' %}</h3>
	<ul class="menu-drop">
		{% set url = PATH.getAlias(REQUEST.vs()) %}
	    {% set previousLevel = 0 %} {# khởi tạo level để so sánh #}
	    {% set openUl = 0 %} {# biến để track có bao nhiêu ul được mở #}
	    {% set openLi = 0 %} {# biến để track có bao nhiêu li được mở #}
	    {% for item in listProductCategories %}
	        {% if item.getLevel == 0 %}
	            {% set itemLv0 = item %}
	        {% endif %}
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
	        <ul>
	        {% endif %}
	        <li>
	            <a href="{{ BASE_URL ~ item.getPath }}" title="{{ item.getTitle }}">
	                {{ item.getTitle }}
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
	</ul>
</div>

<div class="product-bottom">
	<h3 class="cate">Best Sellers</h3>
	<div class="product-go">
		<div class="fashion-grid">
			<a href="single.html"><img class="img-responsive " src="images/pr.jpg" alt=""></a>
		</div>
		<div class="fashion-grid1">
			<h6 class="best2"><a href="single.html" >Lorem ipsum dolor sitamet consectetuer  </a></h6>
			<span class="price-in1">$40.00</span>
		</div>
		<div class="clearfix"> </div>
	</div>
</div>

<div class="tag">
	<h3 class="cate">Tags</h3>
	<div class="tags">
		<ul>
			<li><a href="#">design</a></li>
			<li><a href="#">fashion</a></li>
			<li><a href="#">lorem</a></li>
			<li><a href="#">dress</a></li>
			<li><a href="#">fashion</a></li>
			<li><a href="#">dress</a></li>
			<li><a href="#">design</a></li>
			<li><a href="#">dress</a></li>
			<li><a href="#">design</a></li>
			<li><a href="#">fashion</a></li>
			<li><a href="#">lorem</a></li>
			<li><a href="#">dress</a></li>
		<div class="clearfix"> </div>
		</ul>
	</div>
</div>