{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock %}
{% block header %}{{ LANG.t('forum_header',"Diễn đàn Nội Bộ") }} {% endblock %}
{% block body %}
<div class="col-md-12">
    <!-- Default box -->
    <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}save{{ data.getId?'/'~data.getId:'' }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}" method="post" enctype="multipart/form-data">
    <div class="box">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not edit %}{% lang forum_create_topics_title = 'Tạo Chủ đề mới' %}
                {% else %}{% lang forum_edit_topics_title = 'Chỉnh sửa Chủ đề: ' %} <b>{{ data.getTitle }}</b>{% endif %}
            </h3>
            <div id="sticker" class="pull-right">
                <div class="pull-right btn-group">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</button>
                    <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL ~ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) }}'"><i class="fa fa-reply"></i> {% lang global_cancel = 'Bỏ qua' %}</button>
                </div>
            </div>
        </div><!-- .box-header -->
        <div class="box-body">
            <div class="nav-tabs-custom">
                <ul class="nav nav-tabs">
                    <li class="active">
                        <a id="tab-article-info" href="#article-info" data-toggle="tab">{% lang elearning_tab_detail = 'Nội dung chính' %}</a>
                    </li>
                </ul>
                <div class="tab-content">
                    {% include 'Forum/form.tab.info.tpl' %}
                </div>
            </div>
        </div><!-- /.box-body -->
    </div><!-- /.box -->
    </form>
</div>
{% endblock %}
{% block custom_js %}
{% set categoryPrefix = 'topics_' %}
{% include 'Category/checklist.js.tpl' %}
{% include 'Elearning/form.js.tpl' %}
{% endblock %}
