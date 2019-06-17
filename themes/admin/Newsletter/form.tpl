<form id="frm" name="frm" role="form" action="{{ MODULE_URL }}save{% if item.getId %}/{{ item.getId }}{% endif %}" method="post" enctype="multipart/form-data">
<div class="box">
	<div class="box-header with-border">
        {% if not item.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
        {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
        <h3 class="box-title">
            {% if not item.getId %}{% lang newsletter_create_title = 'Tạo bản tin mới' %}
            {% else %}{% lang newsletter_edit_title = 'Chỉnh sửa bản tin: ' %} <b>{{ item.getTitle }}</b>{% endif %}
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
                <li class="active">
                    <a id="tab-newsletter-info" href="#newsletter-info" data-toggle="tab">{% lang newsletter_tab_info = 'Nội dung chính' %}</a>
                </li>
                {% if SETTING.s('newsletter_show_images', 1) %}
                    <li>
                        <a id="tab-newsletter-images" href="#newsletter-images" data-toggle="tab">{% lang newsletter_tab_images = 'Banner hình ảnh' %}</a>
                    </li>
                {% endif %}
            </ul>

            <div class="tab-content">
                <div id="newsletter-info" class="tab-pane active">
                    {% include 'Newsletter/form.tab.info.tpl' %}
                </div>
                <div id="newsletter-images" class="tab-pane">
                    {% fileinput REQUEST.vs(0) = item.getId group = 'image' responsive = false %}
                </div>
            </div>
        </div>
    </div><!-- .box-body -->

    <div class="box-footer">
        <div class="btn-group pull-right">
            <button type="button" name="cancel" class="btn btn-default" onclick="location.href='{{ MODULE_URL }}'"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</button>
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>
        </div>
    </div>
</div>
</form>