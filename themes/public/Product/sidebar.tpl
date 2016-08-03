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

{#<div class="product-bottom">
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
</div>#}

{% set showAttribute = 0 %}
{% for attr in productAttributes %}
	{% if listAttributeTypes[attr.getType] in ['list', 'radio', 'checkbox', 'color'] %}
		{% set showAttribute = 1 %}
	{% endif %}
{% endfor %}

{% if productAttributes is not empty and showAttribute %}
<div class="tag">
	<h3 class="cate">{% lang product_property_filter = 'Lọc theo thuộc tính' %}</h3>
	<div class="tags">
		<form action="{{ MODULE_URL }}filter" method="post">
		{% for attr in productAttributes %}
			{% if listAttributeTypes[attr.getType] in ['list', 'radio', 'checkbox', 'color'] %}
				<div class="form-group">
					<label>
						{{ attr.getTitle }}
					</label>
					{% if listAttributeTypes[attr.getType] == 'list' %}
						<select name="attribute_{{ attr.getId }}" class="form-control">
						{% for item in attr.getListItems %}
							<option value="{{ item.getTitle }}"{{ item.getTitle in filterValues ? ' selected="selected"' }}>
								{{ item.getTitle }}
							</option>
						{% endfor %}
						</select>
					{% endif %}

					{% if listAttributeTypes[attr.getType] == 'radio' %}
						{% for item in attr.getListItems %}
							<div class="radio"{{ loop.first ? ' style="margin-top:0"' }}>
					            <label class="no-padding">
					                <input type="radio" name="attribute_{{ attr.getId }}" value="{{ item.getTitle }}" class="minimal"{{ item.getTitle in filterValues ? ' checked="checked"' }} />
					                {{ item.getTitle }}
					            </label>
					        </div>
				        {% endfor %}
					{% endif %}

					{% if listAttributeTypes[attr.getType] == 'checkbox' %}
						{% for item in attr.getListItems %}
							<div class="checkbox"{{ loop.first ? ' style="margin-top:0"' }}>
					            <label class="no-padding">
					                <input type="checkbox" name="attribute_{{ attr.getId }}[]" value="{{ item.getId }}" class="minimal"{{ item.getId in filterItems ? ' checked="checked"' }} />
					                {{ item.getTitle }}
					            </label>
					        </div>
				        {% endfor %}
					{% endif %}

					{% if listAttributeTypes[attr.getType] == 'color' %}
						{% for item in attr.getListItems %}
							<div class="checkbox"{{ loop.first ? ' style="margin-top:0"' }}>
					            <label class="no-padding">
					                <input type="checkbox" name="attribute_{{ attr.getId }}[]" value="{{ item.getId }}" class="minimal"{{ item.getId in filterItems ? ' checked="checked"' }} />
					                <span class="badge" style="background:{{ item.getValue }}">&nbsp;</span>
					                {{ item.getTitle }}
					            </label>
					        </div>
					    {% endfor %}
					{% endif %}
				</div><!-- .form-group -->
			{% endif %}
		{% endfor %}
			<div class="form-group">
				<button class="btn btn-primary">{% lang product_filter = 'Lọc' %}</button>
			</div>
		</form>
	</div><!-- .tags -->
</div><!-- .tag -->
{% endif %}