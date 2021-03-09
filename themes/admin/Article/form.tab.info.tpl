<div id="article-info" class="tab-pane active">
    <div class="row">
        <div class="col-md-9">
            <div class="row">
                <div class="form-group col-md-6">
                    <label for="title">{{ LANG.t(REQUEST.vs(0) ~ '_title', 'Tiêu đề') }} <small class="label bg-red">{% lang article_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class="form-control inputSlug" id="title" name="title" placeholder="{{ LANG.t(REQUEST.vs(0) ~ '_title_placeholder', "Nhập vào tên bài viết") }}" value="{{ article.getTitle }}">
                    <p class="help-block">{{ LANG.t(REQUEST.vs(0) ~ '_title_help', "Tên bài viết hiển thị trên trang nội dung") }}.</p>
                </div>
                <div class="form-group col-md-6">
                    <label for="title_tag">{% lang article_title_tag = 'Thẻ tiêu đề' %}</label>
                    <div class="pull-right text-muted">{% lang global_char_no = 'Số ký tự' %}: <strong><span id="title_tag_count">{{ article.getTitleTag|length }}</span></strong>/70</div>
                    <input type="text" class="ch-count form-control" data-max-length="70" id="title_tag" name="title_tag" placeholder="" value="{{ article.getTitleTag }}"/>
                    <p class="help-block">{% lang article_titletag_help = 'Thẻ tiêu đề &lt;title&gt; hiển thị trên trình duyệt hoặc trên Google' %}.</p>
                </div>
            </div>
            <div class="row">
                <div class="form-group col-md-6">
                    <label for="slug">{% lang article_slug = 'SEO link' %} <small class="label bg-red">{% lang article_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class="form-control returnSlug" id="slug" name="slug" placeholder="{% lang noedit article_seolink_placeholder = 'ten-bai-viet' %}" value="{{ article.getSlug }}"/>
                    <p class="help-block">{% lang article_slug_help = 'SEO link tự động thêm hậu tố nếu bị trùng lặp' %}.</p>
                </div>
                <div class="form-group col-md-6">
                    <label for="keyword">{% lang article_keyword = 'Từ khóa' %}</label>
                    <input type="text" class="form-control" id="keyword" name="keyword" placeholder="" value="{{ article.getKeyword }}"/>
                    <p class="help-block">{% lang article_keyword_help = 'Từ khoá cho thẻ meta keywords, thường không được ứng dụng' %}.</p>
                </div>
            </div>
            <div class="row">
            {% if SETTING.s(REQUEST.vs(0) ~ '_show_intro', 1) %}
                <div class="form-group col-md-6">
                    <label for="intro">{% lang article_intro = 'Giới thiệu ngắn' %}</label>
                    <textarea rows="3" class="form-control{{ SETTING.s(REQUEST.vs(0)~'_enable_intro_rte')?' vcms-rte' }}" id="intro" name="intro" placeholder="">{{ article.getIntro }}</textarea>
                    <p class="help-block">{% lang article_intro_help = 'Xuất hiện ở các trang danh sách bài viết' %}.</p>
                </div>
            {% endif %}
            {% if SETTING.s(REQUEST.vs(0) ~ '_show_description', 1) %}
                <div class="form-group col-md-6">
                    <label for="description">{% lang article_description = 'Mô tả' %}</label>
                    <div class="pull-right text-muted">{% lang global_char_no = 'Số ký tự' %}: <strong><span id="description_count">{{ article.getDescription|length }}</span></strong>/320</div>
                    <textarea rows="3" class="ch-count form-control" id="description" data-max-length="320" name="description" placeholder="">{{ article.getDescription }}</textarea>
                    <p class="help-block">{% lang article_description_help = 'Mô tả cho meta description, xuất hiện trên Search Engine' %}.</p>
                </div>
            {% endif %}
            </div>
            {% if SETTING.s(REQUEST.vs(0) ~ '_show_content', 1) %}
                <div class="row">
                    <div class="col-md-12 form-group">
                        <label for="content">{% lang article_content = 'Nội dung' %}</label>
                        <textarea style="height: 500px;" rows="3" class="form-control vcms-rte" id="content" name="content" placeholder="">{{ article.getContent }}</textarea>
                    </div>
                </div>
            {% endif %}
            <div class="row">
                {% if article.getId %}
                <div class="col-md-2 pull-right">
                    <a class="btn btn-danger" data-title="{{ article.getTitle }}" title="{% lang noedit article_btn_delete_hint = 'Xoá bài này' %}" data-url="{{ MODULE_URL }}delete/{{ article.getId }}&return={{ REQUEST.vs(0)~'/index' }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="fa fa-close"></i> {% lang global_btn_delete = 'Xóa' %}</a>
                </div>
                {% endif %}
                <div class="col-md-10">
                    <label>{% lang log_list = 'Lịch sử chỉnh sửa' %}</label>
                    <table class="table table-hover table-striped">
                        {% for log in article.getLogs %}
                        <tr>
                            <td>{{ log.getDescription|raw }}</td>
                            <td><time>{{ log.getCreatedAt|date('d/m/Y H:i:s') }}</time>
                            <td>{% if log.getArchieve is not empty %}<a data-toggle="lightbox" data-remote="{{ MODULE_URL }}viewArchieve/{{ log.getArchieve.getId }}&return={{ REQUEST.get('return') }}" data-title="{{ article.getTitle }}" data-width="1000" title="{% lang article_view_revision = 'Xem phiên bản này' %}" class="btn-xs btn btn-info"><i class="fa fa-newspaper-o"></i></a>{% endif %}</td>
                        </tr>
                        {% endfor %}
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            {% if SETTING.s(REQUEST.vs(0) ~ '_allow_edit_profile') %}
            <div class="form-group">
                {% set profile = article.author %}
                {% if profile is empty %}
                    {% set profile = ADMIN.profile %}
                {% endif %}
                <label>Tác giả</label>
                <select data-placeholder="{% lang profile_input_name = 'Nhập tên hồ sơ' %}" name="author_profile_id" style="width: 100%;" class="profile-select-user" required>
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
                        {% if not article.getId %}{% lang article_publish_immediately = 'Ngay lập tức' %}
                        {% else %}
                        {{ article.getPublishedAt|date('d/m/Y H:i:s') }}
                        {% endif %}
                    </label>
                </div>
                <div class="radio">
                    <label>
                        <input id="date_choose" type="radio" name="publish" value="1" /> {% lang article_publish_date = 'Chọn ngày' %}:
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
                        <label>{% lang article_order = 'Thứ tự' %}</label>
                        <input type="number" value="{{ article.getOrder }}" name="order" class="form-control" />
                    </div>
                </div>
            {% endif %}
            {% if SETTING.s(REQUEST.vs(0) ~ '_show_categories', 1) %}
                <div class="form-group">
                    <label>{% lang article_categories_id = 'Danh mục' %}</label>
                    {% set categoryPrefix = 'articles_' %}
                    {% set data = article %}
                    {% include 'Category/checklist.tpl' %}
                </div>
            {% endif %}
            {% if SETTING.s(REQUEST.vs(0) ~ '_show_faqs',1) %}
            {% set faqs = article.getFaqs %}
                <div class="form-group">
                    <label>{% lang article_faqs = 'FAQs' %}</label>
                    <select data-placeholder="{% lang article_add_faqs = 'Nhập tên FAQs' %}" name="faqs_id" style="width: 100%;" class="article-faqs select2">
                        {% if faqs is not empty %}
                        <option value="{{ faqs.getId }}" selected>{{ faqs.getName }}</option>
                        {% else %}
                        <option></option>
                        {% endif %}
                    </select>
                </div>
            {% endif %}
            {% if SETTING.s(REQUEST.vs(0) ~ '_show_tags', 0) %}
                {% taginput article = article.getId %}
            {% endif %}
            {% if SETTING.s(REQUEST.vs(0) ~ '_show_image_by_tab', 0) == 0 %}
                {% fileinput REQUEST.vs(0) = article.getId group = 'image' responsive = false %}
            {% endif %}
            {% if SETTING.s(REQUEST.vs(0) ~ '_show_docs_by_tab', 0) == 0 %}
                {% fileinput REQUEST.vs(0) = article.getId group = 'document' responsive = false %}
            {% endif %}
            <div class="form-group">
                <label>{% lang article_status = 'Trạng thái' %}</label>
                {% if ADMIN.hasPermission(REQUEST.vs(0)~'/approve') %}
                <div class="checkbox">
                    <input type="radio" name="status" class="minimal" value="0" {% if article.getStatus == 0 %} checked {% endif %}> {% lang article_hide = 'Ẩn' %}
                    <br/>
                    <input type="radio" name="status" class="minimal" value="1" {% if not data or article.getStatus == 1 %} checked {% endif %}> {% lang article_active = 'Kích hoạt' %}
                    <br/>
                    {% if SETTING.s(REQUEST.vs(0)~'_status_home',0) %}
                        <input type="radio" name="status" class="minimal" value="2" {% if article.getStatus == constant('VSArticleStatus::ON_HOME') %} checked {% endif %}> {% lang article_status_home = 'Trang chủ' %}
                    <br/>
                    {% endif %}
                    {% if SETTING.s(REQUEST.vs(0)~'_status_highlight',0) %}
                        <input type="radio" name="status" class="minimal" value="3" {% if article.getStatus == constant('VSArticleStatus::HIGHLIGHT') %} checked {% endif %}> {% lang article_status_highlight = 'Nổi bật' %}
                    {% endif %}
                </div>
                {% if SETTING.s(REQUEST.vs(0) ~ '_show_highlight_attribute', 0) %}
                    {% include 'Article/form.tab.attribute.tpl' %}
                {% endif %}
                {% else %}
                
                <input type="hidden" name="status" value="0">
                <div class="callout callout-warning">
                    <p>Bài viết <b>cần được xét duyệt</b> sau khi đăng.</p>
                </div>
                {% endif %}
                <button id="preview"  type="button" class="btn btn-primary"><i class="fa fa-eye"></i> {% lang global_preview = 'Preview' %}</button>
            </div>
        </div>
    </div>
</div>
