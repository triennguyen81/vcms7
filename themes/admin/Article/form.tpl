{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/timepicker/bootstrap-timepicker.min.css">
{% endblock %}
{% block header %}{% lang article_header = 'Quản lý Bài viết' %}{% endblock %}
{% block body %}
<div class="col-md-12">
    <!-- Default box -->
    <div class="box">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not edit %}{% lang article_create_title = 'Tạo Bài viết mới' %}
                {% else %}{% lang article_edit_title = 'Chỉnh sửa Bài viết: ' %} <b>{{ data.getTitle }}</b>{% endif %}
            </h3>
        </div>
        <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}{% if not edit %}new{%else%}edit{% endif %}" method="post" enctype="multipart/form-data">
            <div class="box-body">
                <div class="col-md-9">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="articles_title">{% lang article_title = 'Tiêu đề' %} <small class="label bg-red">{% lang article_required = 'Bắt buộc' %}</small></label>
                            <input type="text" class="form-control inputSlug" id="articles_title" name="articles_title" placeholder="{% lang noedit article_title_placeholder = "Nhập vào tên bài viết" %}" value="{{ data.getTitle }}">
                            <p class="help-block">{% lang article_title_help = "Tên bài viết hiển thị trên trang nội dung" %}.</p>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="articles_title_tag">{% lang article_title_tag = 'Thẻ tiêu đề' %}</label>
                            <input type="text" class="form-control" id="articles_title_tag" name="articles_title_tag" placeholder="" value="{{ data.getTitleTag }}"/>
                            <p class="help-block">{% lang article_titletag_help = "Thẻ tiêu đề &lt;title&gt; hiển thị trên trình duyệt"%}.</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="articles_slug">{% lang article_slug = 'SEO link' %} <small class="label bg-red">{% lang article_required = 'Bắt buộc' %}</small></label>
                            <input type="text" class="form-control returnSlug" id="articles_slug" name="articles_slug" placeholder="{% lang noedit article_seolink_placeholder = "ten-bai-viet" %}" value="{{ data.getSlug }}"/>
                            <p class="help-block">{% lang article_slug_help = "SEO link tự động thêm hậu tố nếu bị trùng lặp"%}.</p>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="articles_keyword">{% lang article_keyword = 'Từ khóa' %}</label>
                            <input type="text" class="form-control" id="articles_keyword" name="articles_keyword" placeholder="" value="{{ data.getKeyword }}"/>
                            <p class="help-block">{% lang article_keyword_help = "Từ khoá cho thẻ meta keywords, thường không được ứng dụng" %}.</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="articles_intro">{% lang article_intro = 'Giới thiệu ngắn' %}</label>
                            <textarea rows="3" class="form-control" id="articles_intro" name="articles_intro" placeholder="">{{ data.getIntro }}</textarea>
                            <p class="help-block">{% lang article_intro_help = "Xuất hiện ở các trang danh sách bài viết" %}.</p>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="articles_description">{% lang article_description = 'Mô tả' %}</label>
                            <textarea rows="3" class="form-control" id="articles_description" name="articles_description" placeholder="">{{ data.getDescription }}</textarea>
                            <p class="help-block">{% lang article_description_help = "Mô tả cho meta description, xuất hiện trên Search Engine" %}.</p>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="articles_content">{% lang article_content = 'Nội dung' %}</label>
                            <textarea rows="3" class="form-control vcms-rte" id="articles_content" name="articles_content" placeholder="">{{ data.getContent }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>{% lang article_publish_time = "Thời gian đăng bài" %}</label>
                        <div class="radio">
                            <label>
                                <input checked type="radio" name="articles_publish" value="0" />
                                {% if not edit %}{% lang article_publish_immediately = "Ngay lập tức" %}
                                {% else %}
                                {{ data.publishedTime }}
                                {% endif %}
                            </label>
                        </div>
                        <div class="radio">
                            <label>
                                <input id="date_choose" type="radio" name="articles_publish" value="1" /> {% lang article_publish_date = "Chọn ngày" %}:
                            </label>
                        </div>
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-calendar"></i>
                            </div>
                            <input id="datepicker" value="" type="text" name="articles_start_date" class="datepicker form-control" placeholder="{{ SETTING.s('datetime_date_format',"dd/mm/yyyy") }}" />
                        </div>
                        <div class="input-group bootstrap-timepicker timepicker">
                            <div class="input-group-addon">
                                <i class="fa fa-clock-o"></i>
                            </div>
                            <input id="timepicker" value="" type="text" name="articles_start_time" class="form-control" />
                        </div>
                    </div>
                    <div class="form-group">
                        <label>{% lang article_categories_id = 'Danh mục' %} <small class="label bg-red">{% lang article_required = 'Bắt buộc' %}</small></label>
                        {% set catprefix = 'articles_' %}
                        {% include 'Category/checklist.tpl' %}
                    </div>
                    {% taginput articles_tags = data.getId %}
                    <div class="form-group">
                        <label>{% lang article_status = 'Trạng thái' %}</label>
                        <div class="checkbox">
                            <input type="hidden" name="articles_status" value="0">
                            <input type="checkbox" id="articles_status" name="articles_status" class="minimal" value="1" {% if not data or data.getStatus %} checked {% endif %}> {% lang article_active = 'Kích hoạt' %}
                        </div>
                    </div>
                    <input id="file_data_object_type" type="hidden" value="{{ REQUEST.vs(0) }}" />
                    <input id="file_data_item_id" type="hidden" value="{{ data.getId }}" />
                    {% include 'File/data.tpl' %}
                    <button type="submit" class="btn btn-primary">{% lang article_save = 'Lưu' %}</button>
                    <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL }}'">{% lang article_cancel = 'Bỏ qua' %}</button>
                </div>
            </div>
            <!-- /.box-body -->
            {% if data.getId %}<input type="hidden" id="articles_id" name="articles_id" value="{{ data.getId }}" />{% endif %}
            {% if categoryData.getId %}<input type="hidden" id="category_data_id" name="category_data_id" value="{{ categoryData.getId }}" />{% endif %}
        </form>
    </div>
    <!-- /.box -->
</div>
{% endblock %}
{% block custom_js %}
<script type="text/javascript">
$('#date_choose').change(function() {
    if($(this).is(':checked')) {
        $('#datepicker').focus();
    }
});
</script>
{% include 'partials/date.picker.tpl' %}
{% include 'partials/time.picker.tpl' %}
{% if not edit %}
{% include 'partials/slug.tpl' %}
{% endif %}
{% endblock %}
