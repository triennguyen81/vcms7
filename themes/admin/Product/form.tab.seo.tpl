<div id="product_seo" class="tab-pane">
    <div class="row">
        <div class="form-group col-md-6">
            <label for="products_slug">{% lang product_slug = 'SEO link' %}</label>
            {{ product.getParentSlug }}<input type="text" class="form-control returnSlug inputSlug" id="products_slug" name="products_slug" placeholder="" value="{{ product.getSlug }}"/>
        </div>
        <div class="form-group col-md-6">
            <label for="products_title_tag">{% lang product_title_tag = 'Tag tiêu đề' %}</label>
            <input type="text" class="form-control" id="products_title_tag" name="products_title_tag" placeholder="" value="{{ product.getTitleTag }}"/>
        </div>
        <div class="form-group col-md-6">
            <label for="products_keyword">{% lang product_meta_keyword = 'Thẻ Meta keyword' %}</label>
            <textarea rows="3" class="form-control" id="products_meta_keyword" name="products_meta_keyword" placeholder="">{{ product.getMetaKeyword }}</textarea>
        </div>
        <div class="form-group col-md-6">
            <label for="products_description">{% lang product_meta_description = 'Thẻ Meta description' %}</label>
            <textarea rows="3" class="form-control" id="products_meta_description" name="products_meta_description" placeholder="">{{ product.getMetaDescription }}</textarea>
        </div>
    </div>
</div><!-- #product_seo -->
