<section id="sidebar-left">
	<div class="category-product" id="list-cat-sidebar">
	    <div class="title-cate" id="title-cate-home">
	         <h4><img src="{{ PUBLIC_ASSETS_URL }}img/icon-list-product.png" alt="">danh mục sản phẩm</h4>
	    </div> 
	    <div class="title-cate" id="title-cate-tablet">
	         <h4><img src="{{ PUBLIC_ASSETS_URL }}img/icon-list-product.png" alt="">danh mục sản phẩm</h4>
	    </div>   
	    <div class="list-cate" id="list-cate-tablet">
	    	<ul class="lv1">
			    {% set previousLevel = 0 %} {# khởi tạo level để so sánh #}
			    {% set openUl = 0 %} {# biến để track có bao nhiêu ul được mở #}
			    {% set openLi = 0 %} {# biến để track có bao nhiêu li được mở #}
			    {% for item in childCatProduct %}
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
			</ul><!-- .lv1 -->
	    </div> 
	    <div class="banner-sidebar">
		    {% for key,item in banner_page %}
		        {% if item.getData('representative')!='2' %}
			        <div class="img">
				        <img src="{{ item.getImageUrl }}" alt="{{ key }}">
				    </div>
		        {% endif %}
		    {% endfor %}
		</div>
    </div>
    <div class="listcattefixed">
    	<div class="title-cate" id="sideba-fixed">
	         <h4><img src="{{ PUBLIC_ASSETS_URL }}img/icon-list-product.png" alt="">danh mục sản phẩm</h4>
	    </div>
	    <div class="list-cate" id="catefixed">
	    	<ul class="lv1">
			    {% set previousLevel = 0 %} {# khởi tạo level để so sánh #}
			    {% set openUl = 0 %} {# biến để track có bao nhiêu ul được mở #}
			    {% set openLi = 0 %} {# biến để track có bao nhiêu li được mở #}
			    {% for item in childCatProduct %}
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
			</ul><!-- .lv1 -->
	    </div> 
    </div>
</section>

<nav id="nav-menu-page" class="open-m-extend-pro visible-xs visible-sm" data-fix-extend="#menu-cate">
    <button class="btn btn-info btn-md"><i class="fa fa-navicon"></i></button>
    <div class="lbl">Danh mục sản phẩm</div>
</nav><!-- #nav menu page -->
<div class="m-extend-overlay-pro close-m-extend-pro"></div>

<nav id="menu-cate" class="m-extend-pro m-extend-fix-right">
<div class="title"><i class="fa fa-bars" aria-hidden="true"></i> sản phẩm</div>
    <ul class="lv1">
        {% set previousLevel = 0 %} {# khởi tạo level để so sánh #}
        {% set openUl = 0 %} {# biến để track có bao nhiêu ul được mở #}
        {% set openLi = 0 %} {# biến để track có bao nhiêu li được mở #}
        {% for item in childCatProduct %}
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
            <li{{ item.isLeaf ? '' : ' class="have-child"' }}><a href="{{ BASE_URL }}{{ item.getPath }}">{{ item.getTitle }}</a>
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
</nav><!-- #min-menu-page -->
