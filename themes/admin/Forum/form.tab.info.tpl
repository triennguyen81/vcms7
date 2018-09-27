<div id="article-info" class="tab-pane active">
    <div class="row">
        <div class="col-md-4">
            <div class="form-group">
                <label for="title">{% lang article_title = 'Tiêu đề' %} <small class="label bg-red">{% lang article_required = 'Bắt buộc' %}</small></label>
                <input type="text" class="form-control inputSlug" id="title" name="title" placeholder="{% lang noedit article_title_placeholder = 'Nhập vào tên bài viết' %}" value="{{ data.getTitle }}">
                <p class="help-block">{% lang article_title_help = 'Tên bài viết hiển thị trên trang nội dung' %}.</p>
            </div>
            <div class="form-group">
                <label for="intro">{% lang article_intro = 'Giới thiệu ngắn' %}<small class="label bg-red">{% lang article_required = 'Bắt buộc' %}</small></label>
                <textarea rows="3" class="form-control" id="intro" name="intro" placeholder="">{{ data.getIntro }}</textarea>
                <p class="help-block">{% lang article_intro_help = 'Xuất hiện ở các trang danh sách bài viết' %}.</p>
            </div>
            <div class="row">
                <div class="form-group col-md-6">
                    <label>{% lang article_status = 'Trạng thái' %}</label>
                    <div>
                        <input type="radio" id="status" name="status" class="minimal" value="0" {% if data.getStatus==0 %} checked {% endif %}> {% lang article_hide = 'Ẩn' %}
                       
                        <input type="radio" id="status" name="status" class="minimal" value="1" {% if not data or data.getStatus==1 %} checked {% endif %}> {% lang article_active = 'Kích hoạt' %}
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label>{% lang topic_category = 'Chuyên mục' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                {% set height = 240 %}
                {% set categoryPrefix = 'topics_' %}
                {% include 'Category/checklist.tpl' %}
            </div>
        </div>
        <div class="col-md-8">
            <div class="form-group">
                <label for="content">{% lang elearning_content = 'Nội dung' %}<small class="label bg-red">{% lang article_required = 'Bắt buộc' %}</small></label>
                <textarea rows="3" class="form-control vcms-rte" id="content" name="content" placeholder="">{{ data.getContent }}</textarea>
            </div>
        </div>
    </div>
</div>
