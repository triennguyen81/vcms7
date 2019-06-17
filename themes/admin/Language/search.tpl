{% extends 'layout.tpl' %}
{% block header %}{% lang language_index_header = 'Quản lý ngôn ngữ' %}{% endblock %}
{% block body %}
<div class="col-md-12">
    {% include 'Language/quicksearch.tpl' %}
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-book text-light-blue"></i>
            <h3 class="box-title">
                {% lang language_search_result = 'Kết quả tìm kiếm cho cụm từ' %}: <b>{{ keyword }}</b>
                 - {% lang language_search_language = 'Ngôn ngữ' %}: <b>{{ languages[languageid].getName }}</b>
                - {% lang language_search_type = 'Loại' %}: <b>{{ langtype | title }}</b>
            </h3>
            {% include 'partials/paging.tpl' %}
        </div>
        <div class="box-body" id="group-items">
            <div class="col-md-12">
                <p class="help-block">{% lang language_search_help = 'Bạn có thể chỉnh sửa những đoạn văn bản được tìm thấy dưới đây bằng cách thay đổi nội dung sau, hệ thống sẽ tự động lưu với thay đổi của bạn. Trường hợp hệ thống không tự động lưu, nút lưu sẽ tự động kích hoạt, bấm vào nút này để chỉnh sửa những gì bạn đã thay đổi.' %}</p>
            </div>
            {% for key,langitem in langitems %}
            <div class="col-md-6">
                <div class="item-key bg-aqua">
                    <label>{{ langitem.getKey }}</label>
                    <div class="pull-right"><button data-id="{{ langitem.getId }}" id="btn-{{ langitem.getId }}" type="button" class="btn btn-save btn-success" disabled><i class="fa fa-save"></i></button></div>
                </div>
                <div class="item-group">
                    <div class="form-group">
                        <textarea id="li-{{ langitem.getId }}" data-id="{{ langitem.getId }}" class="form-control" {% if not langitem[language.getId] %}placeholder="{% lang noedit language_not_translated = 'Chưa được dịch' %}"{% endif %}>{{ langitem.getValue }}</textarea>
                    </div>
                </div>
            </div>
            {% endfor %}
        </div>
        <div class="box-footer">
            {% include 'partials/paging.tpl' %}
        </div>
    </div>
</div>
{% endblock %}
{% block custom_css %}
<style>
.item-key { padding: 5px 0px 0px 10px; }
.item-group { margin-bottom: 20px; }
.btn-save { padding: 4px 10px; margin: -5px 0 0;}
</style>
{% endblock %}
{% block custom_js %}
{% include 'Language/saveitem.js.tpl' %}
{% endblock %}
