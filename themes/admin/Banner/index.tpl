{% extends 'layout.tpl' %}
{% block header %}
    {{ LANG.t(REQUEST.vs(0) ~ '_index_header',"Banner") }}
{% endblock %}

{% block custom_css %}
{% include 'partials/stick_button_save.css.tpl' %}
{% endblock custom_css %}

{% block body %}
{% hasperm 'banner/add' 'banner/edit' %}
<div class="col-md-5">
    <hasperm>
    <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}{% if not edit %}index{%else%}edit{% endif %}" method="post" enctype="multipart/form-data">
    <div class="box">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not edit %}
                    {{ LANG.t(REQUEST.vs(0) ~  '_create_title', 'Tạo Banner mới') }}
                {% else %}
                    {{ LANG.t(REQUEST.vs(0) ~ '_edit_title', 'Chỉnh sửa Banner: ') }} <b>{{ data.getTitle }}</b>
                {% endif %}
            </h3>

            <div id="sticker" class="btn-group pull-right">
                <button type="submit" class="btn btn-primary">{% lang banner_save = 'Lưu' %}</button>
                <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL }}'">{% lang banner_cancel = 'Bỏ qua' %}</button>
            </div>
        </div>
        <div class="box-body">
            <div class="form-group">
                <label for="banners_title">{% lang banner_title = 'Tiêu đề' %} <small class="label bg-red">{% lang banner_required = 'Bắt buộc' %}</small></label>
                <input type="text" class="form-control inputSlug" id="banners_title" name="banners_title" placeholder="" value="{{ data.getTitle }}">
            </div>
            {% if ADMIN.isRoot %}
                <div class="form-group">
                    <label for="banners_key">{% lang banner_key = 'Khoá' %}</label>
                    <input type="text" class="form-control" id="banners_key" name="banners_key" value="{{ data.getKey }}">
                    <p class="help-block">{% lang banner_key_help = "Lưu ý: Tính năng này chỉ dành cho Root Admin của VCMS để thiết kế thuộc tính." %}
                </div>
            {% endif %}

            {% set fileSettingDimension = data.getKey|lower %}
            {% include "File/data.tpl" %}

            {% if SETTING.s(REQUEST.vs(0) ~ '_show_url', 0) %}
                <div class="form-group">
                    <label>{{ LANG.t(REQUEST.vs(0) ~ '_url', 'Link URL') }}</label>
                    <div class="input-group">
                        <input id="banner_{{ data.getId }}" type="text" name="banners_url" value="{{ data.getUrl }}" class="form-control">
                        <span class="input-group-btn">
                            <a href="{{ REQUEST.r }}file/index/&call-from=setting&type={{ SETTING.s(REQUEST.vs(0) ~ '_url_file_type', 'video') }}&setting=banner_{{ data.getId }}&limit=1" class="btn btn-default" data-popup="vsbox" data-type="iframe" data-title="{% lang noedit file_list = 'Danh sách file' %}" title="{% lang noedit file_list = 'Danh sách file' %}">
                                <i class="fa fa-file-video-o"></i>
                            </a>
                        </span>
                    </div>
                    <p class="help-block">
                        {{ LANG.t(REQUEST.vs(0) ~ '_url_helper', 'Chọn file video từ danh sách hoặc nhập link url của video') }}
                        {% if SETTING.s(REQUEST.vs(0) ~ '_file_' ~ fileType ~  '_show_extension_allow', 1) %}
                            <br/>{% lang file_data_extension_allow = 'Định dạng file cho phép:' %} <small class="label label-info">{{ SETTING.s('file_' ~ SETTING.s(REQUEST.vs(0) ~ '_url_file_type', 'video') ~ '_extension_allow') }}</small>
                        {% endif %}
                    </p>
                    {% if data.getUrl and SETTING.s(REQUEST.vs(0) ~ '_show_video', 1) %}
                        <video controls>
                            <source src="{{ data.getUrl }}" type="video/{{ STRING.getLast(data.getData('video'), '.') }}">
                            {% lang banner_browser_not_support = 'Trình duyệt của bạn không hỗ trợ HTML video.' %}
                        </video>
                    {% endif %}
                </div>
            {% endif %}
            <div class="form-group">
                <label>{% lang global_status = "Trạng thái" %}</label>
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="banners_status" value="1"{{ data.getStatus or data is not defined ? 'checked="checked"' }} class="minimal" /> {% lang global_enable = "Kích hoạt" %}
                    </label>
                </div>
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="banners_status" value="0"{{ data is defined and data.getStatus == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_disable = "Vô hiệu hóa" %}
                    </label>
                </div>
            </div>
        </div><!-- /.box-body -->
        {% if data.getId %}<input type="hidden" id="banners_id" name="banners_id" value="{{ data.getId }}" />{% endif %}
        {% if categoryData.getId %}<input type="hidden" id="category_data_id" name="category_data_id" value="{{ categoryData.getId }}" />{% endif %}
        <div class="box-footer"></div><!-- /.box-footer-->
    </div><!-- /.box -->
    </form>
    </hasperm>
</div>
{% endperm %}
<div class="col-md-7">
    <form action="{{ MODULE_URL }}MultiUpdate" method="post" id="form_multi_update_banners">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{{ LANG.t(REQUEST.vs(0) ~ '_list', 'Danh sách Banner') }}</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <table id="treetable" class="table table-responsive table-hover table-striped">
                <tr>
                    {% hasperm 'banner/edit' %}
                    <th style="width: 20px"><hasperm><input id="chkAllBanners" name="chkAll" class="minimal" type="checkbox"></hasperm></th>
                    {% endperm %}
                    <th>ID</th>
                    <th>{% lang banner_avatar = 'Avatar' %}</th>
                    <th>{% lang banner_title = 'Tiêu đề' %}</th>
                    {% hasperm 'banner/edit' %}
                    <th style="width: 100px"><hasperm>{% lang global_order = 'Thứ tự' %}</hasperm></th>
                    <th style="width: 80px"><hasperm>{% lang global_status = 'Trạng thái' %}</hasperm></th>
                    <th style="width: 40px"><hasperm>{% lang global_edit = 'Sửa' %}</hasperm></th>
                    {% endperm %}
                    {% hasperm 'banner/delete' %}
                    <th style="width: 40px"><hasperm>{% lang global_delete = 'Xoá' %}</hasperm></th>
                    {% endperm %}
                </tr>
                {% for key, row in list %}
                    <tr>
                        {% hasperm 'nolock' 'banner/edit' %}
                        <td>
                            <hasperm>
                            <input name="chkId[]" class="minimal chkBanner" type="checkbox" value="{{ row.getId }}">
                            </hasperm>
                        </td>
                        {% endperm %}
                        <td>{{ row.getId }}</td>
                        <td>
                            {% if listFilesBanners[key].getImageUrl %}
                                <a href="{{ listFilesBanners[key].getImageUrl }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ listFilesBanners[key].getFileName }}" title="{% lang file_view_image = 'Xem hình đầy đủ' %}">
                                    <img src="{{ listFilesBanners[key].getImageThumbUrl(100, 90) }}" alt="{{ listFilesBanners[key].getName }}" />
                                </a>
                            {% endif %}
                        </td>
                        <td><a href="#" id="banners_title" class="editableText" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getTitle }}" data-url="{{ MODULE_URL }}updateField" href="javascript:;">{{ row.getTitle }}</a></td>
                        {% hasperm 'nolock' 'banner/edit' %}
                        <td>
                            <input name="chkOrder[]" type="text" class="form-control" value="{{ row.getOrder }}" />
                            <input name="hdId[]" type="hidden" class="form-control" value="{{ row.getId }}" />
                        </td>
                        <td id="td-{{ row.getId }}">
                            {% if row.getStatus %}
                            <a href="javascript:setStatus({{ row.getId }},'disable')" title="{% lang noedit global_btn_active = 'Trạng thái đang bật, bấm vào đây để TẮT' %}"><i class="fa fa-2x fa-toggle-on"></i></a>
                            {% else %}
                            <a href="javascript:setStatus({{ row.getId }},'enable')" title="{% lang noedit global_btn_disable = 'Trạng thái đang tắt, bấm vào đây để BẬT' %}"><i class="fa fa-2x fa-toggle-off"></i></a>
                            {% endif %}
                        </td>
                        <td><a href="{{ MODULE_URL }}edit/{{ row.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                        {% endperm %}
                        {% hasperm 'nolock' 'banner/delete' %}
                        <td><a data-objact="delete" data-objname="{{ row.getTitle }}" data-objid="{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                        {% endperm %}
                    </tr>
                {% endfor %}
            </table>
        </div>
        <!-- /.box-body -->
        <div class="box-footer">
            {% hasperm 'banner/edit' %}
            <hasperm>
            <div class="btn-group">
                <button name="action_multi_change_order" class="btn btn-info" type="submit" value="1" title="{% lang noedit global_button_order_title = 'Cập nhật thứ tự' %}"><i class="fa fa-sort-numeric-asc"></i> {% lang global_button_order = 'Sắp xếp' %}</button>
                <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_button_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i> {% lang global_button_delete = 'Xóa' %}</button>
            </div>
            </hasperm>
            {% endperm %}
        </div>
    </div>
    <!-- /.box -->
    </form>
    </div>
{% endblock %}
{% block custom_js %}
{% include 'partials/rte.tpl' %}
{% include 'partials/filer.tpl' %}
{% include 'partials/confirm.tpl' %}
{% include 'partials/setStatus.tpl' %}
{% include 'partials/editable.tpl' %}
{% include 'partials/stick_button_save.js.tpl' %}
{% if not edit %}
{% include 'partials/slug.tpl' %}
{% endif %}
<script type="text/javascript">
jQuery(function ($) {
    $(document).ready(function() {
        initCheckAll('#form_multi_update_banners', '#chkAllBanners', '.chkBanner');
    });
});
</script>
{% endblock custom_js %}
