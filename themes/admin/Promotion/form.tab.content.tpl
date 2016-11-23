<div id="content" class="tab-pane">
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="promotions_intro">{% lang promotion_slug = 'Đường dẫn' %}</label>
                <input value="{{ promotion.getSlug }}" class="returnSlug form-control" name="promotions_slug" placeholder="{% lang noedit promotion_slug_placeholder = 'Đường dẫn trang chi tiết chương trình' %}" />
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="promotions_intro">{% lang promotion_intro = 'Giới thiệu ngắn' %}</label>
                <textarea rows="3" class="form-control" name="promotions_intro" placeholder="{% lang noedit promotion_intro_placeholder = 'Nhập vào mô tả chương trình' %}">{{ promotion.getIntro }}</textarea>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
                <label for="promotions_content">{% lang promotion_content = 'Nội dung chương trình' %}</label>
                <textarea class="form-control vcms-rte" name="promotions_content" placeholder="{% lang noedit promotion_content_placeholder = 'Nhập vào nội dung chi tiết chương trình' %}">{{ promotion.getContent }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            {% if SETTING.s(REQUEST.vs(0) ~ '_show_image', 1) %}
                {% include 'File/data.tpl' %}
            {% endif %}
        </div>
    </div>

</div>
