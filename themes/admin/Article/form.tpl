{% extends 'layout.tpl' %}

{% block header %}
    {{ LANG.t(REQUEST.vs(0) ~ '_header', 'Quản lý Bài viết') }}
{% endblock %}

{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/timepicker/bootstrap-timepicker.min.css">
{% if SETTING.s(REQUEST.vs(0) ~ '_has_related_product',0) %}
<link rel="stylesheet" href="{{ ADMIN_THEME_URL }}Product/assets/css/dist/style.css">
{% endif %}
{% if SETTING.s(REQUEST.vs(0) ~ '_has_related_article',0) %}
    {% include 'Article/list.articles.css.tpl' %}
{% endif %}
{% endblock custom_css %}

{% block body %}
<div class="col-md-12">
    <!-- Default box -->
    <form id="frm-article" name="frm-article" role="form" action="{{ MODULE_URL }}save{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}{{ paramsReturn is defined ? '&' ~ paramsReturn }}" method="post" enctype="multipart/form-data">
    <input id="article-id" type="hidden" name="id" value="{{ article.getId }}">
    <div class="box">
        <div class="box-header with-border">
            {% if not article.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not article.getId %}{% lang article_create_title = 'Tạo Bài viết mới' %}
                {% else %}{% lang article_edit_title = 'Chỉnh sửa Bài viết: ' %} <b>{{ article.getTitle }}</b>{% endif %}
            </h3>
            <div id="sticker" class="pull-right">
                <div class="pull-right btn-group">
                    {% hasperm REQUEST.vs(0)~'/all' %}<button type="button" name="cancel" class="btn btn-default" onclick="location.href='{{ paramsReturn is defined ? STRING.replace(MODULE_URL, REQUEST.vs(0) ~ '/', '') ~ STRING.replace(paramsReturn, 'return=', '') : MODULE_URL ~ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) }}'"><i class="fa fa-reply"></i> {% lang global_cancel = 'Bỏ qua' %}</button>{% endperm %}
                    <button id="btn-submit" type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</button>
                    
                </div>
            </div>
        </div><!-- .box-header -->
        <div class="box-body">
            <div class="nav-tabs-custom">
                <ul class="nav nav-tabs">
                    <li class="active">
                        <a id="tab-article-info" href="#article-info" data-toggle="tab">{% lang article_tab_detail = 'Nội dung chính' %}</a>
                    </li>
                    {# {% if SETTING.s(REQUEST.vs(0) ~ '_show_faqs_by_tab', 0) and SETTING.s(REQUEST.vs(0) ~ '_show_faqs', 0) %}
                        <li>
                            <a id="tab-article-faqs" href="#article-faqs" data-toggle="tab">{% lang article_tab_faqs = 'FAQs' %}</a>
                        </li>
                    {% endif %} #}
                    {% if SETTING.s(REQUEST.vs(0) ~ '_show_image_by_tab', 0) and SETTING.s(REQUEST.vs(0) ~ '_show_image', 1) %}
                        <li>
                            <a id="tab-article-images" href="#article-images" data-toggle="tab">{% lang article_tab_image = 'Hình ảnh' %}</a>
                        </li>
                    {% endif %}
                    {% if SETTING.s(REQUEST.vs(0) ~ '_show_docs_by_tab', 0) and SETTING.s(REQUEST.vs(0) ~ '_show_doc', 1) %}
                        <li>
                            <a id="tab-article-images" href="#article-documents" data-toggle="tab">{% lang article_tab_doc = 'Tài liệu' %}</a>
                        </li>
                    {% endif %}
                    {% if SETTING.s(REQUEST.vs(0) ~ '_allow_select_attribute', 0) and SETTING.s(REQUEST.vs(0) ~ '_show_attribute_by_tab', 0) %}
                        <li>
                            <a id="tab-article-attributes" href="#article-attributes" data-toggle="tab">{{ LANG.t(REQUEST.vs(0) ~ '_tab_attribute', 'Thuộc tính') }}</a>
                        </li>
                    {% endif %}
                    {% if SETTING.s(REQUEST.vs(0) ~ '_has_related_article',0) %}
                        <li>
                            <a id="tab-article-related" href="#article-related" data-toggle="tab">{% lang article_tab_realted = 'Bài viết liên quan' %}</a>
                        </li>
                    {% endif %}
                    {% if SETTING.s(REQUEST.vs(0) ~ '_has_related_product',0) %}
                        <li>
                            <a id="tab-article-products" href="#article-products" data-toggle="tab">{% lang article_tab_product = 'Sản phẩm liên quan' %}</a>
                        </li>
                    {% endif %}
                    {% if SETTING.s('seo_enable_hreflang',0) %}
                        <li>
                            <a id="tab-article-hreflang" href="#article-hreflang" data-toggle="tab">{% lang article_tab_hreflang = 'Phiên bản ngôn ngữ' %}</a>
                        </li>
                    {% endif %}
                </ul>
                <div class="tab-content">
                    {% include 'Article/form.tab.info.tpl' %}
                    {% if SETTING.s(REQUEST.vs(0) ~ '_show_faqs_by_tab', 0) %}
                        {% include 'Article/form.tab.faqs.tpl' %}
                    {% endif %}
                    {% if SETTING.s(REQUEST.vs(0) ~ '_show_image_by_tab', 0) %}
                        {% include 'Article/form.tab.image.tpl' %}
                    {% endif %}
                    {% if SETTING.s(REQUEST.vs(0) ~ '_show_docs_by_tab', 0) %}
                        {% include 'Article/form.tab.doc.tpl' %}
                    {% endif %}
                    {% if SETTING.s(REQUEST.vs(0) ~ '_allow_select_attribute', 0) and SETTING.s(REQUEST.vs(0) ~ '_show_attribute_by_tab', 0) %}
                        {% include 'Article/form.tab.attribute.tpl' %}
                    {% endif %}
                    {% if SETTING.s(REQUEST.vs(0) ~ '_has_related_article',0) %}
                        {% include 'Article/form.tab.related.tpl' %}
                    {% endif %}
                    {% if SETTING.s(REQUEST.vs(0) ~ '_has_related_product',0) %}
                        {% include 'Article/form.tab.product.tpl' %}
                    {% endif %}
                    {% if SETTING.s('seo_enable_hreflang',0) %}
                        {% include 'Article/form.tab.hreflang.tpl' %}
                    {% endif %}
                </div>
            </div>
            
        </div><!-- /.box-body -->
        {% if article.getId %}<input type="hidden" id="id" name="id" value="{{ article.getId }}" />{% endif %}
        {% if categoryarticle.getId %}<input type="hidden" id="category_data_id" name="category_data_id" value="{{ categoryarticle.getId }}" />{% endif %}
    </div><!-- /.box -->
    {% include 'Article/preview.tpl' %}
    </form>
</div>
{% endblock body %}

{% block custom_js %}
{% include 'partials/modal.confirm.tpl' %}
{% include 'Article/form.js.tpl' %}
{% include 'partials/editable.tpl' %}
<script>
    $('#preview').click(function() {
        var title = $('#title').val();
        var content=$('#content').val();
        $('#preview-content').html(content).text();
        $('#preview-title').text(title);
        $('#frm-project').modal('show');
    });  
    $( "#edit_info" ).click(function() {
       $('#frm-contact').modal('show');
    });
    $( "#inbox" ).click(function() {
    	//alert(" {{ MODULE_URL }}index#spambox ");
       window.location.href = " {{ MODULE_URL }}index ";
    });
    $( "#spambox" ).click(function() {
    	//alert(" {{ MODULE_URL }}index#spambox ");
       window.location.href = " {{ MODULE_URL }}spambox ";
    });
</script>
{% endblock custom_js %}