{% if SETTING.s(REQUEST.vs(0) ~ '_show_tab_seo', 1) %}
    <div id="product_seo" class="tab-pane">
        <div class="row">
            <div class="form-group col-md-6">
            {% if SETTING.s(REQUEST.vs(0) ~ '_seo_use_slug', 1) %}
                <label for="products_slug">{% lang product_slug = 'SEO link' %} <small class="label bg-red">{% lang global_required= 'Bắt buộc' %}</small></label>
                {{ product.getParentSlug }}<input type="text" class="form-control returnSlug inputSlug" id="products_slug" name="slug" placeholder="" value="{{ product.getSlug }}"/>
            {% endif %}
            </div>
            <div class="form-group col-md-6">
                <label for="products_title_tag">{% lang product_title_tag = 'Tag tiêu đề' %}</label>
                <input type="text" class="form-control" id="products_title_tag" name="title_tag" placeholder="" value="{{ product.getTitleTag }}"/>
            </div>
            <div class="form-group col-md-6">
                <label for="products_keyword">{% lang product_meta_keyword = 'Thẻ Meta keyword' %}</label>
                <textarea rows="3" class="form-control" id="products_meta_keyword" name="meta_keyword" placeholder="">{{ product.getMetaKeyword }}</textarea>
            </div>
            <div class="form-group col-md-6">
                <label for="products_description">{% lang product_meta_description = 'Thẻ Meta description' %}</label>
                <textarea rows="3" class="form-control" id="products_meta_description" name="meta_description" placeholder="">{{ product.getMetaDescription }}</textarea>
            </div>
        </div>
    </div><!-- #product_seo -->
{% else %}
    <input class="returnSlug inputSlug" type="hidden" name="slug" value="{{ product.getSlug }}" />
{% endif %}
