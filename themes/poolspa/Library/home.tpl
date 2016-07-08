{% extends 'layout.tpl' %}

{% block custom_css %}

{% endblock custom_css %}

{% block body %}

<div id="main" role="main">
    <div class="banner-slider">
        {% include 'partials/banner.tpl' %}
    </div>
    <!--end banner slider-->

    <!--breadrumd-->
    <section class="container">
        {% include 'partials/breadcrumb.tpl' %}

        <div class="content-about">
            <div class="title">
                <h3>{{ LANG.t('library_title',' Thư viện') }}</h3>
                <img src="{{ PUBLIC_ASSETS_URL }}img/border-bot-title.png" alt="">
            </div>

            <div class="content-library">
                <div class="row">
	                {% for cateCatalog in cateCatalog %}
	                    <div class="col-md-4">
	                        <a href="{{ cateCatalog.getItemSlug }}">
	                            <h5><span><img src="{{ listFilesCatalog[cateCatalog.getId].getImageThumbUrl(44, 44) }}" alt=""></span>{{ cateCatalog.getTitle }}</h5>
	                            <p>{{ cateCatalog.getIntro [0:100]}}...</p>
	                        </a>
	                    </div>
	                {% endfor %}

	                {% for cateLibrary in cateLibrary %}
	                    <div class="col-md-4">
	                        <a href="{{ cateLibrary.getItemSlug }}">
	                            <h5><span><img src="{{ listFilesLibrary[cateLibrary.getId].getImageThumbUrl(44, 44) }}" alt=""></span>{{ cateLibrary.getTitle }}</h5>
	                            <p>{{ cateLibrary.getIntro [0:100]}}...</p>
	                        </a>
	                    </div>
	                {% endfor %}

	                {% for cateLibraryImage in cateLibraryImage %}
	                    <div class="col-md-4">
	                        <a href="{{ cateLibraryImage.getItemSlug }}">
	                            <h5><span><img src="{{ listFilesLibraryImage[cateLibraryImage.getId].getImageThumbUrl(44, 44) }}" alt=""></span>{{ cateLibraryImage.getTitle }}</h5>
	                            <p>{{ cateLibraryImage.getIntro [0:100]}}...</p>
	                        </a>
	                    </div>
	                {% endfor %}
                </div>
            </div>
            
        </div>
    </section>
</div>
{% include 'partials/partner.tpl' %}
{% endblock %}

{% block custom_js %}

{% endblock custom_js %}

