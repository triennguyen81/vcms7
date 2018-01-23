<form id="frm" name="frm" role="form" action="{{ MODULE_URL }}contentsSave{% if item.getId %}/{{ item.getId }}{% endif %}" method="post" enctype="multipart/form-data">
<input type="hidden" name="newsletter_id" value="{{ newsletter.getId }}">
<div class="box">
	<div class="box-header with-border">
        {% if not item.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
        {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
        <h3 class="box-title">
            {% if not item.getId %}{% lang newsletter_create_title = 'Tạo nội dung mới' %}
            {% else %}{% lang newsletter_edit_title = 'Chỉnh sửa nội dung: ' %} <b>{{ item.getTitle }}</b>{% endif %}
        </h3>

        <div id="sticker" class="pull-right">
            <div class="btn-group pull-right">
                <button type="button" name="cancel" class="btn btn-default" onclick="location.href='{{ MODULE_URL }}'"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</button>
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>
            </div>
        </div>
    </div><!-- .box-header -->

    <div class="box-body">
        <div class="nav-tabs-custom">
            <ul class="nav nav-tabs">
            {% for lang in LANG.getAll(true) %}
                <li{{ LANG.getContentLanguage.getId == lang.getId ? ' class="active"' }}>
                    <a id="tab-content-{{ lang.getCode }}" href="#content-{{ lang.getCode }}" data-toggle="tab">{{ lang.getName }}</a>
                </li>
            {% endfor %}
            </ul>

            <div class="tab-content">
                <div id="content-{{ LANG.getContentLanguage.getCode }}" class="tab-pane active">
                	<div class="form-group">
                        <label for="title">{% lang newsletter_title = 'Tiêu đề' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                        <input type="text" class="form-control inputSlug" id="title" name="title" placeholder="" value="{{ item.getTitle }}">
                    </div>
                    <div class="form-group">
                        <label for="link">{% lang newsletter_link = 'URL liên kết đến nội dung này' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                        <input type="text" class="form-control" id="link" name="link" placeholder="" value="{{ item.getLink }}"/>
                        <p class="help-block">{% lang newsletter_link_help = 'Định dạng hợp lệ là http://...' %}</p>
                    </div>
                    <div class="form-group">
                        <label for="time">{% lang newsletter_time = 'Thời gian' %}</label>
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-calendar"></i>
                            </div>
                            <input value="{{ item.getTime != '0000-00-00' and item.getId ? item.getTime|date('d/m/Y') }}" type="text" id="time" name="time" class="datepicker form-control" placeholder="{{ SETTING.s('datetime_date_format',"dd/mm/yyyy") }}" />
                        </div>
                        <p class="help-block">{% lang newsletter_time_help = 'Định dạng hợp lệ là dd/mm/yyyy' %}</p>
                    </div>
                    <div class="form-group">
                        <label for="order">{% lang newsletter_order = 'Thứ tự' %}</label>
                        <input type="text" class="form-control" id="order" name="order" placeholder="" value="{{ item.getOrder }}">
                        <p class="help-block">{% lang newsletter_order_help = 'Dữ liệu hợp lệ là các chữ số từ 0-9, sắp xếp theo thứ tự giảm dần' %}</p>
                    </div>
                    {% if SETTING.s(REQUEST.vs(0) ~ '_contents_show_categories', 1) %}
                        <div class="form-group">
                            <label>{% lang newsletter_categories = 'Danh mục' %}</label>
                            {% set categoryPrefix = 'newsletter_contents_' %}
                            {% set data = item %}
                            {% include 'Category/checklist.tpl' %}
                        </div>
                    {% endif %}
                </div><!-- .tab-pane -->
                {% for lang in LANG.getAll(true) if LANG.getContentLanguage.getId != lang.getId %}
                    <div id="content-{{ lang.getCode }}" class="tab-pane">
                        <div class="form-group">
                            <label for="title_{{ lang.getCode }}">{% lang newsletter_title = 'Tiêu đề' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                            <input type="text" class="form-control inputSlug" id="title_{{ lang.getCode }}" name="title_{{ lang.getCode }}" placeholder="" value="{{ item.getTitleLang(lang.getCode) }}">
                        </div>
                        <div class="form-group">
                            <label for="link_{{ lang.getCode }}">{% lang newsletter_link = 'URL liên kết đến nội dung này' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                            <input type="text" class="form-control" id="link_{{ lang.getCode }}" name="link_{{ lang.getCode }}" placeholder="" value="{{ item.getLinkLang(lang.getCode) }}"/>
                            <p class="help-block">{% lang newsletter_link_help = 'Định dạng hợp lệ là http://...' %}</p>
                        </div>
                    </div>
                {% endfor %}
            </div><!-- .tab-content -->
        </div><!-- .nav-tabs-custom -->
    </div><!-- .box-body -->

    <div class="box-footer">
        <div class="btn-group pull-right">
            <button type="button" name="cancel" class="btn btn-default" onclick="location.href='{{ MODULE_URL }}'"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</button>
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>
        </div>
    </div>
</div>
</form>