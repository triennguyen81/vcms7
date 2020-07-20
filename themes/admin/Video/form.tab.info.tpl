<div id="video-info" class="tab-pane active">
    <div class="row">
        <div class="col-md-9">
            <div class="row">
                <div class="form-group col-md-6">
                    <label for="title">{{ LANG.t(REQUEST.vs(0) ~ '_title', 'Tiêu đề') }} <small class="label bg-red">{% lang video_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class="form-control inputSlug" id="title" name="title" placeholder="{{ LANG.t(REQUEST.vs(0) ~ '_title_placeholder', "Nhập vào tên bài viết") }}" value="{{ video.getTitle }}">
                    <p class="help-block">{{ LANG.t(REQUEST.vs(0) ~ '_title_help', "Tên bài viết hiển thị trên trang nội dung") }}.</p>
                </div>
                <div class="form-group col-md-6">
                    <label for="title_tag">{% lang video_title_tag = 'Thẻ tiêu đề' %}</label>
                    <div class="pull-right text-muted">{% lang global_char_no = 'Số ký tự' %}: <strong><span id="title_tag_count">{{ video.getTitleTag|length }}</span></strong>/70</div>
                    <input type="text" class="ch-count form-control" data-max-length="70" id="title_tag" name="title_tag" placeholder="" value="{{ video.getTitleTag }}"/>
                    <p class="help-block">{% lang video_titletag_help = 'Thẻ tiêu đề &lt;title&gt; hiển thị trên trình duyệt hoặc trên Google' %}.</p>
                </div>
            </div>
            <div class="row">
                <div class="form-group col-md-6">
                    <label for="slug">{% lang video_slug = 'SEO link' %} <small class="label bg-red">{% lang video_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class="form-control returnSlug" id="slug" name="slug" placeholder="{% lang noedit video_seolink_placeholder = 'ten-bai-viet' %}" value="{{ video.getSlug }}"/>
                    <p class="help-block">{% lang video_slug_help = 'SEO link tự động thêm hậu tố nếu bị trùng lặp' %}.</p>
                </div>
                <div class="form-group col-md-6">
                    <label for="keyword">{% lang video_keyword = 'Từ khóa' %}</label>
                    <input type="text" class="form-control" id="keyword" name="keyword" placeholder="" value="{{ video.getKeyword }}"/>
                    <p class="help-block">{% lang video_keyword_help = 'Từ khoá cho thẻ meta keywords, thường không được ứng dụng' %}.</p>
                </div>
            </div>
            <div class="row">
            {% if SETTING.s(REQUEST.vs(0) ~ '_show_intro', 1) %}
                <div class="form-group col-md-6">
                    <label for="intro">{% lang video_intro = 'Giới thiệu ngắn' %}</label>
                    <textarea rows="3" class="form-control{{ SETTING.s(REQUEST.vs(0)~'_enable_intro_rte')?' vcms-rte' }}" id="intro" name="intro" placeholder="">{{ video.getIntro }}</textarea>
                    <p class="help-block">{% lang video_intro_help = 'Xuất hiện ở các trang danh sách bài viết' %}.</p>
                </div>
            {% endif %}
            {% if SETTING.s(REQUEST.vs(0) ~ '_show_description', 1) %}
                <div class="form-group col-md-6">
                    <label for="description">{% lang video_description = 'Mô tả' %}</label>
                    <div class="pull-right text-muted">{% lang global_char_no = 'Số ký tự' %}: <strong><span id="description_count">{{ video.getDescription|length }}</span></strong>/320</div>
                    <textarea rows="3" class="ch-count form-control" id="description" data-max-length="320" name="description" placeholder="">{{ video.getDescription }}</textarea>
                    <p class="help-block">{% lang video_description_help = 'Mô tả cho meta description, xuất hiện trên Search Engine' %}.</p>
                </div>
            {% endif %}
            </div>
            <div class="form-group">
                <label for="url">{% lang video_url = 'Đường dẫn' %} <small class="label bg-red">{% lang video_required = 'Bắt buộc' %}</small></label>
                <input name="url" id="url" class="form-control" value="{{ video.getUrl }}">
            </div>
        </div>
        <div class="col-md-3">
            {% if SETTING.s(REQUEST.vs(0) ~ '_allow_edit_profile') %}
            <div class="form-group">
                {% set profile = video.author %}
                {% if profile is empty %}
                    {% set profile = ADMIN.profile %}
                {% endif %}
                <label>Tác giả</label>
                <select data-placeholder="{% lang profile_input_name = 'Nhập tên hồ sơ' %}" name="author_profile_id" style="width: 100%;" class="profile-select-user">
                    {% if profile is not empty %}
                    <option value="{{ profile.getId }}" selected>{{ profile.fullname }}</option>
                    {% else %}
                    <option></option>
                    {% endif %}
                </select>
            </div>
            {% endif %}
            {% if SETTING.s(REQUEST.vs(0) ~ '_order_by', 'published_at') == 'published_at' %}
            <div class="form-group">
                <label>{{ LANG.t(REQUEST.vs(0) ~ '_publish_time', "Thời gian đăng bài") }}</label>
                <div class="radio">
                    <label>
                        <input checked type="radio" name="publish" value="0" />
                        {% if not video.getId %}{% lang video_publish_immediately = 'Ngay lập tức' %}
                        {% else %}
                        {{ video.getPublishedAt|date('d/m/Y H:i:s') }}
                        {% endif %}
                    </label>
                </div>
                <div class="radio">
                    <label>
                        <input id="date_choose" type="radio" name="publish" value="1" /> {% lang video_publish_date = 'Chọn ngày' %}:
                    </label>
                </div>
                <div class="input-group">
                    <div class="input-group-addon">
                        <i class="fa fa-calendar"></i>
                    </div>
                    <input id="datepicker" value="" type="text" name="start_date" class="date-picker form-control" placeholder="{{ SETTING.s('datetime_date_format',"dd/mm/yyyy") }}" />
                </div>
                <div class="input-group bootstrap-timepicker">
                    <div class="input-group-addon">
                        <i class="fa fa-clock-o"></i>
                    </div>
                    <input value="" type="text" name="start_time" class="form-control timepicker" />
                </div>
            </div>
            {% endif %}
            {% if SETTING.s(REQUEST.vs(0) ~ '_order_by', 'published_at') == 'order' %}
                <div class="row">
                    <div class="form-group col-md-6">
                        <label>{% lang video_order = 'Thứ tự' %}</label>
                        <input type="number" value="{{ video.getOrder }}" name="order" class="form-control" />
                    </div>
                </div>
            {% endif %}
            {% if SETTING.s(REQUEST.vs(0) ~ '_show_categories', 1) %}
                <div class="form-group">
                    <label>{% lang video_categories_id = 'Danh mục' %}</label>
                    {% set categoryPrefix = 'videos_' %}
                    {% set data = video %}
                    {% include 'Category/checklist.tpl' %}
                </div>
            {% endif %}
            {% if SETTING.s(REQUEST.vs(0) ~ '_show_tags', 0) %}
                {% taginput video = video.getId %}
            {% endif %}
            {% if SETTING.s(REQUEST.vs(0) ~ '_show_image_by_tab', 0) == 0 %}
                {% fileinput REQUEST.vs(0) = video.getId group = 'image' responsive = false %}
            {% endif %}
            {% if SETTING.s(REQUEST.vs(0) ~ '_show_docs_by_tab', 0) == 0 %}
                {% fileinput REQUEST.vs(0) = video.getId group = 'document' responsive = false %}
            {% endif %}
            <div class="form-group">
                <label>{% lang video_status = 'Trạng thái' %}</label>
                <div class="checkbox">
                    <input type="radio" name="status" class="minimal" value="0" {% if video.getStatus == 0 %} checked {% endif %}> {% lang video_hide = 'Ẩn' %}
                    <br/>
                    <input type="radio" name="status" class="minimal" value="1" {% if not data or video.getStatus == 1 %} checked {% endif %}> {% lang video_active = 'Kích hoạt' %}
                    <br/>
                    {% if SETTING.s(REQUEST.vs(0)~'_status_home',0) %}
                        <input type="radio" name="status" class="minimal" value="2" {% if video.getStatus == constant('VSArticleStatus::ON_HOME') %} checked {% endif %}> {% lang video_status_home = 'Trang chủ' %}
                    <br/>
                    {% endif %}
                    {% if SETTING.s(REQUEST.vs(0)~'_status_highlight',0) %}
                        <input type="radio" name="status" class="minimal" value="3" {% if video.getStatus == constant('VSArticleStatus::HIGHLIGHT') %} checked {% endif %}> {% lang video_status_highlight = 'Nổi bật' %}
                    {% endif %}
                </div>
            </div>
        </div>
    </div>
</div>
