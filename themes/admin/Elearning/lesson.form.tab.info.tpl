<div id="article-info" class="tab-pane active">
    <div class="row">
        <div class="col-md-4">
            <div class="form-group">
                <label for="title">{% lang article_title = 'Tiêu đề' %} <small class="label bg-red">{% lang article_required = 'Bắt buộc' %}</small></label>
                <input type="text" class="form-control inputSlug" id="title" name="title" placeholder="{% lang noedit article_title_placeholder = 'Nhập vào tên bài viết' %}" value="{{ lesson.getTitle }}">
                <p class="help-block">{% lang article_title_help = 'Tên bài viết hiển thị trên trang nội dung' %}.</p>
            </div>
            <div class="form-group">
                <label for="intro">{% lang article_intro = 'Giới thiệu ngắn' %}</label>
                <textarea rows="3" class="form-control" id="intro" name="intro" placeholder="">{{ lesson.getIntro }}</textarea>
                <p class="help-block">{% lang article_intro_help = 'Xuất hiện ở các trang danh sách bài viết' %}.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="row">
                <div class="form-group col-md-6">
                    <label>{% lang article_order = 'Thứ tự' %}</label>
                    <input type="number" value="{{ lesson.getOrder }}" name="order" class="form-control" />
                    <p class="help-block">Dùng để sắp xếp thứ tự hiển thị</p>
                </div>
                <div class="form-group col-md-6">
                    <label>{% lang article_status = 'Trạng thái' %}</label>
                    <div>
                        <input type="radio" id="status" name="status" class="minimal" value="0" {% if lesson.getStatus==0 %} checked {% endif %}> {% lang article_hide = 'Ẩn' %}
                        <br/>
                        <input type="radio" id="status" name="status" class="minimal" value="1" {% if not lesson or lesson.getStatus==1 %} checked {% endif %}> {% lang article_active = 'Kích hoạt' %}
                        {% if SETTING.s(REQUEST.vs(0)~'_status_home',0) %}
                        <br/>
                        <input type="radio" id="status" name="status" class="minimal" value="2" {% if lesson.getStatus==2 %} checked {% endif %}> {% lang article_status_home = 'Trang chủ' %}
                        {% endif %}
                        {% if SETTING.s(REQUEST.vs(0)~'_status_highlight',0) %}
                        <br/>
                        <input type="radio" id="status" name="status" class="minimal" value="3" {% if lesson.getStatus==3 %} checked {% endif %}> {% lang article_status_heighlight = 'Nổi bật' %}
                        {% endif %}

                    </div>
                </div>
            </div>
            <div class="form-group">
                <label>{% lang lesson_teacher = 'Giảng viên' %}</label>
                <select name="teacher_id" class="form-control select2">
                    {% for teacher in teachers %}
                    <option value="{{ teacher.getId }}"{{ lesson.getTeacherId==teacher.getId?' selected':'' }}>{{ teacher.getName }}</option>
                    {% endfor %}
                </select>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label>{% lang lesson_category = 'Môn học' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                {% set height = 240 %}
                {% set categoryPrefix = 'lessons_' %}
                {% set categories = subjects %}
                {% set data = lesson %}
                {% include 'Category/checklist.tpl' %}
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group">
                <label for="content">{% lang elearning_content = 'Nội dung' %}</label>
                <textarea rows="10" class="form-control vcms-rte" id="content" name="content" placeholder="">{{ lesson.getContent }}</textarea>
            </div>
        </div>
        <div class="col-md-12">
            {% if SETTING.s(REQUEST.vs(0) ~ '_show_image', 1) %}
                {% include 'File/data.tpl' %}
            {% endif %}
        </div>
    </div>
</div>
