<div class="banner-page">
	{% for key,item in banner_page %}
        {% if item.getData('representative')=='2' %}
	        <img src="{{ item.getImageUrl }}" alt="{{ key }}">
        {% endif %}
    {% endfor %}
    <!-- <img src="{{ PUBLIC_ASSETS_URL }}img/banner-page.jpg" alt=""> -->
    {% include 'partials/breadcrumb.tpl' %}
</div>