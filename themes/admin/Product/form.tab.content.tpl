{% if SETTING.s(REQUEST.vs(0) ~ '_show_content', 1) %}
<div id="product_content" class="tab-pane">
    <div class="form-group">
            <label for="products_intro">{% lang product_intro = 'Giới thiệu tóm tắt' %}</label>
            <textarea rows="3" class="form-control {% if SETTING.s(REQUEST.vs(0) ~ '_allow_editor_intro', 0)%}vcms-rte{% endif %}" id="products_intro" name="intro" placeholder="">{{ product.getIntro }}</textarea>
        </div>
    <div class="form-group">
        <label for="products_content">{% lang product_content = 'Nội dung' %}</label>
        <textarea rows="3" class="form-control vcms-rte" id="products_content" name="content" placeholder="">{{ product.getContent }}</textarea>
    </div>
</div>
{% endif %}
