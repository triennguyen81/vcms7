{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/timepicker/bootstrap-timepicker.min.css">
<style type="text/css">
    .sticky-wrapper{
        width: 113px
    }
</style>
{% endblock %}
{% block header %}
    {{ LANG.t(REQUEST.vs(0) ~ '_header', 'Quản lý Bài viết') }}
{% endblock %}
{% block body %}
<div class="col-md-12">
    <!-- Default box -->
    <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}{% if not edit %}new{%else%}edit{% endif %}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}" method="post" enctype="multipart/form-data">
    <div class="box">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not edit %}{% lang article_create_title = 'Tạo Bài viết mới' %}
                {% else %}{% lang article_edit_title = 'Chỉnh sửa Bài viết: ' %} <b>{{ data.getTitle }}</b>{% endif %}
            </h3>

            <div id="sticker" class="btn-group pull-right">
                <button type="submit" class="btn btn-primary">{% lang article_save = 'Lưu' %}</button>
                <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL ~ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) }}'">{% lang article_cancel = 'Bỏ qua' %}</button>
            </div>
        </div><!-- .box-header -->
        <div class="box-body">
            <div class="col-md-9">
                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="title">{% lang article_title = 'Tiêu đề' %} <small class="label bg-red">{% lang article_required = 'Bắt buộc' %}</small></label>
                        <input type="text" class="form-control inputSlug" id="title" name="title" placeholder="{% lang noedit article_title_placeholder = "Nhập vào tên bài viết" %}" value="{{ data.getTitle }}">
                        <p class="help-block">{% lang article_title_help = "Tên bài viết hiển thị trên trang nội dung" %}.</p>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="title_tag">{% lang article_title_tag = 'Thẻ tiêu đề' %}</label>
                        <input type="text" class="form-control" id="title_tag" name="title_tag" placeholder="" value="{{ data.getTitleTag }}"/>
                        <p class="help-block">{% lang article_titletag_help = "Thẻ tiêu đề &lt;title&gt; hiển thị trên trình duyệt"%}.</p>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="slug">{% lang article_slug = 'SEO link' %} <small class="label bg-red">{% lang article_required = 'Bắt buộc' %}</small></label>
                        <input type="text" class="form-control returnSlug" id="slug" name="slug" placeholder="{% lang noedit article_seolink_placeholder = "ten-bai-viet" %}" value="{{ data.getSlug }}"/>
                        <p class="help-block">{% lang article_slug_help = "SEO link tự động thêm hậu tố nếu bị trùng lặp"%}.</p>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="keyword">{% lang article_keyword = 'Từ khóa' %}</label>
                        <input type="text" class="form-control" id="keyword" name="keyword" placeholder="" value="{{ data.getKeyword }}"/>
                        <p class="help-block">{% lang article_keyword_help = "Từ khoá cho thẻ meta keywords, thường không được ứng dụng" %}.</p>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="intro">{% lang article_intro = 'Giới thiệu ngắn' %}</label>
                        <textarea rows="3" class="form-control" id="intro" name="intro" placeholder="">{{ data.getIntro }}</textarea>
                        <p class="help-block">{% lang article_intro_help = "Xuất hiện ở các trang danh sách bài viết" %}.</p>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="description">{% lang article_description = 'Mô tả' %}</label>
                        <textarea rows="3" class="form-control" id="description" name="description" placeholder="">{{ data.getDescription }}</textarea>
                        <p class="help-block">{% lang article_description_help = "Mô tả cho meta description, xuất hiện trên Search Engine" %}.</p>
                    </div>
                </div>
                {% if hasProduct and SETTING.s(REQUEST.vs(0) ~ '_link_to_article', 0) %}
                    <div class="form-group">
                        <label for="list_articles">{% lang article_select_article = 'Chọn sản phẩm' %}</label>
                        <select id="list_articles" name="list_articles[]" class="form-control" multiple="multiple">
                        {% for key, article in listArticles %}
                            <option value="{{ article.getId }}" selected="selected" title="{{ article.getTitle }}">{{ article.getTitle }}</option>
                        {% endfor %}
                        </select>
                    </div>
                {% endif %}
                {% if SETTING.s(REQUEST.vs(0) ~ '_show_content', 1) %}
                <div class="row">
                    <div class="col-md-12 form-group">
                        <label for="content">{% lang article_content = 'Nội dung' %}</label>
                        <textarea rows="3" class="form-control vcms-rte" id="content" name="content" placeholder="">{{ data.getContent }}</textarea>
                    </div>
                </div>
                {% endif %}
                {% if REQUEST.vs(0)=='showroom' %}
                    <div class="form-group col-md-12">
                        <label for="title">{% lang article_address = 'Địa chỉ' %} <small class="label bg-red">{% lang article_required = 'Bắt buộc' %}</small></label>
                        <input type="text" class="form-control inputSlug" id="address" name="address" placeholder="{% lang noedit article_address_placeholder = "Nhập vào địa chỉ" %}" value="{{ data.getAddress }}">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="title">{% lang article_phone = 'Điện thoại' %}</label>
                        <input type="text" class="form-control inputSlug" id="phone" name="phone" placeholder="{% lang noedit article_phone_placeholder = "Nhập vào số điện thoại" %}" value="{{ data.getPhone }}">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="title">{% lang article_email = 'Email cửa hàng' %}</label>
                        <input type="text" class="form-control inputSlug" id="email" name="email" placeholder="{% lang noedit article_email_placeholder = "Nhập vào email" %}" value="{{ data.getEmail }}">
                    </div>
                {% endif %}
            </div>
            <div class="col-md-3">
                {% if SETTING.s(REQUEST.vs(0) ~ '_order_by', 'published_at') == 'published_at' %}
                    <div class="form-group">
                        <label>{% lang article_publish_time = "Thời gian đăng bài" %}</label>
                        <div class="radio">
                            <label>
                                <input checked type="radio" name="publish" value="0" />
                                {% if not edit %}{% lang article_publish_immediately = "Ngay lập tức" %}
                                {% else %}
                                {{ data.getPublishedAt|date('d/m/Y H:i:s') }}
                                {% endif %}
                            </label>
                        </div>
                        <div class="radio">
                            <label>
                                <input id="date_choose" type="radio" name="publish" value="1" /> {% lang article_publish_date = "Chọn ngày" %}:
                            </label>
                        </div>
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-calendar"></i>
                            </div>
                            <input id="datepicker" value="" type="text" name="start_date" class="datepicker form-control" placeholder="{{ SETTING.s('datetime_date_format',"dd/mm/yyyy") }}" />
                        </div>
                        <div class="input-group bootstrap-timepicker timepicker">
                            <div class="input-group-addon">
                                <i class="fa fa-clock-o"></i>
                            </div>
                            <input id="timepicker" value="" type="text" name="start_time" class="form-control" />
                        </div>
                    </div>
                {% endif %}
                {% if SETTING.s(REQUEST.vs(0) ~ '_order_by', 'published_at') == 'order' %}
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>{% lang article_order = "Thứ tự" %}</label>
                            <input id="order" type="text" name="order" class="form-control" />
                        </div>
                    </div>
                {% endif %}
                {% if SETTING.s(REQUEST.vs(0) ~ '_show_category', 1) %}
                    <div class="form-group">
                        <label>{% lang article_categories_id = 'Danh mục' %} <small class="label bg-red">{% lang article_required = 'Bắt buộc' %}</small></label>
                        {% set catprefix = 'articles_' %}
                        {% include 'Category/checklist.tpl' %}
                    </div>
                {% endif %}
                {% if SETTING.s(REQUEST.vs(0) ~ '_show_tags', 1) %}
                    {% taginput article = data.getId %}
                {% endif %}
                {% if SETTING.s(REQUEST.vs(0) ~ '_show_image', 1) %}
                    {% include 'File/data.tpl' %}
                {% endif %}
                {% if SETTING.s(REQUEST.vs(0) ~ '_show_docs', 0) %}
                    {% set fileObjectType = 'article_docs' %}
                    {% set fileSettingGroup = REQUEST.vs(0) ~ '_docs' %}
                    {% set listFiles = listArticleDocs %}
                    {% include 'File/data.tpl' %}
                {% endif %}

                {% if SETTING.s(REQUEST.vs(0) ~ '_show_url', 0) %}
                    <div class="form-group">
                        <label>{{ LANG.t(REQUEST.vs(0) ~ '_url', 'Link URL') }}</label>
                        <div class="input-group">
                            <input id="banner_{{ data.getId }}" type="text" name="articledata_video" value="{{ data.getData('video') }}" class="form-control">
                            {% if REQUEST.vs(0) != 'distribution' %}
                            <span class="input-group-btn">
                                <a href="{{ REQUEST.r }}file/index/&call-from=setting&type={{ SETTING.s(REQUEST.vs(0) ~ '_url_file_type', 'video') }}&setting=banner_{{ data.getId }}&limit=1" class="btn btn-default" data-popup="vsbox" data-type="iframe" data-title="{% lang noedit file_list = 'Danh sách file' %}" title="{% lang noedit file_list = 'Danh sách file' %}">
                                    <i class="fa fa-file-video-o"></i>
                                </a>
                            </span>
                            {% endif %}
                        </div>
                         {% if REQUEST.vs(0) != 'distribution' %}
                        <p class="help-block">
                            {{ LANG.t(REQUEST.vs(0) ~ '_url_helper', 'Chọn file video từ danh sách hoặc nhập link url của video') }}
                            {% if SETTING.s(REQUEST.vs(0) ~ '_file_' ~ fileType ~  '_show_extension_allow', 1) %}
                                <br/>{% lang file_data_extension_allow = 'Định dạng file cho phép:' %} <small class="label label-info">{{ SETTING.s('file_' ~ SETTING.s(REQUEST.vs(0) ~ '_url_file_type', 'video') ~ '_extension_allow') }}</small>
                            {% endif %}
                        </p>
                        {% if data.getData('video') and SETTING.s(REQUEST.vs(0) ~ '_show_video', 1) %}
                            {% if 'youtube' in data.getData('video') %}
                                <iframe src="https://www.youtube.com/embed/{{ STRING.getLast(data.getData('video'), '=') }}" frameborder="0" allowfullscreen></iframe>
                            {% else %}
                                <video controls>
                                    <source src="{{ data.getData('video') }}" type="video/{{ STRING.getLast(data.getData('video'), '.') }}">
                                    {% lang banner_browser_not_support = 'Trình duyệt của bạn không hỗ trợ HTML video.' %}
                                </video>
                            {% endif %}
                        {% endif %}
                        {% endif %}
                    </div>
                {% endif %}
                <div class="form-group">
                    <label>{% lang article_status = 'Trạng thái' %}</label>
                    <div class="checkbox">
                        <input type="radio" id="status" name="status" class="minimal" value="0" {% if data.getStatus==0 %} checked {% endif %}> {% lang article_hide = 'Ẩn' %}
                        <br/>
                        <input type="radio" id="status" name="status" class="minimal" value="1" {% if not data or data.getStatus==1 %} checked {% endif %}> {% lang article_active = 'Kích hoạt' %}
                        <br/>
                        {% if SETTING.s(REQUEST.vs(0)~'_status_home',0) %}
                            <input type="radio" id="status" name="status" class="minimal" value="2" {% if data.getStatus==2 %} checked {% endif %}> {% lang article_status_home = 'Trang chủ' %}
                        {% endif %}
                        <br/>
                        {% if SETTING.s(REQUEST.vs(0)~'_status_highlight',0) %}
                            <input type="radio" id="status" name="status" class="minimal" value="3" {% if data.getStatus==3 %} checked {% endif %}> {% lang article_status_heighlight = 'Nổi bật' %}
                        {% endif %}

                    </div>
                </div>
            </div>
            {% if SETTING.s(REQUEST.vs(0)~'_has_related_product',0) %}
            <div class="col-md-12">
                <div class="form-group">
                    <label>{% lang article_related_product = "Sản phẩm liên quan" %}</label>
                    <button id="add-products" data-url="{{ BASE_URL }}{{ BASE_ADMIN }}?vs=product/selectList&containerId=product-list" data-toggle="modal" data-target="#modal-ajax" type="button" class="btn btn-info">{% lang article_choose_product_btn = "Chọn sản phẩm" %}</button>
                </div>
                <div class="form-group" id="article-list">
                    {% set items = data.products %}
                    {% if data.getId %}{% set objectId = data.getId %}{% endif %}
                    {% include 'Product/list.products.tpl' %}
                </div>
            </div>
            {% endif %}
        </div><!-- /.box-body -->
        {% if data.getId %}<input type="hidden" id="id" name="id" value="{{ data.getId }}" />{% endif %}
        {% if categoryData.getId %}<input type="hidden" id="category_data_id" name="category_data_id" value="{{ categoryData.getId }}" />{% endif %}
    </div><!-- /.box -->
    </form>
</div>
{% endblock %}
{% block custom_js %}
{% if SETTING.s(REQUEST.vs(0)~'_has_related_product',0) %}
    {% include 'partials/ajax.modal.tpl'%}
    {# List products javascript #}
    {% set productContainerId = "product-list" %}
    {% include 'Product/list.products.js.tpl' %}

<script type="text/javascript">
$('#product-list').on('click','.remove-product',function(){
    var $articleItem = $(this).parents('.product-item');
    {% if data.getId %}
    var $url = "{{ BASE_URL }}{{ BASE_ADMIN }}?vs=product/deleterelated/{{ data.getId }}";
    var $productId = $(this).data('id');
    $.get($url, { product_id: $productId, type: 'Article' })
    .done(function(data){
        if(data.status == false) notie.alert(3, data.message, 3);
        else $productItem.remove();
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
    {% else %} $productItem.remove();
    {% endif %}
});
</script>
{% endif %}

{% include 'partials/filer.tpl' %}
{% include 'partials/rte.tpl' %}
{% if SETTING.s(REQUEST.vs(0) ~ '_show_tags', 1) %}
    {% include 'Tag/input.js.tpl' %}
{% endif %}
<script src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js" type="text/javascript"></script>
<script src="{{ VENDOR_THEME_URL }}bootstrap-number-input/bootstrap-number-input.js" type="text/javascript"></script>
<script type="text/javascript">
$(document).ready(function(){
    $('#date_choose').change(function() {
        if($(this).is(':checked')) {
            $('#datepicker').focus();
        }
    });
    $('#order').bootstrapNumber();
    $("#sticker").sticky({topSpacing: 60, zIndex: 999});
});
</script>
{% include 'partials/date.picker.tpl' %}
{% include 'partials/time.picker.tpl' %}
{% if not edit %}
{% include 'partials/slug.tpl' %}
{% endif %}
{% endblock %}
