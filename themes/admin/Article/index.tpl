{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block header %}{{ LANG.t('articles_header',"Quản lý Bài viết") }}{% endblock %}
{% block body %}
{% hasperm 'article/add' 'article/edit' %}
<div class="col-md-6">
    <hasperm>
    <!-- Default box -->
    <div class="box">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not edit %}{{ LANG.t('articles_create_title',"Tạo Bài viết mới") }}
                {% else %}{{ LANG.t('articles_edit_title',"Chỉnh sửa Bài viết: ") }} <b>{{ data.getTitle }}</b>{% endif %}
            </h3>
        </div>
        <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}{% if not edit %}index{%else%}edit{% endif %}" method="post" enctype="multipart/form-data">
            <div class="box-body">
                <div class="form-group">
                    <label for="articles_title">{{ LANG.t('articles_title','Tiêu đề') }} <small class="label bg-red">{{ LANG.t('articles_required', 'Bắt buộc') }}</small></label>
                    <input type="text" class="form-control inputSlug" id="articles_title" name="articles_title" placeholder="" value="{{ data.getTitle }}">
                </div>
                <div class="form-group">
                    <label for="articles_slug">{{ LANG.t('articles_slug','SEO link') }} <small class="label bg-red">{{ LANG.t('articles_required', 'Bắt buộc') }}</small></label>
                    {{ data.getParentSlug }}<input type="text" class="form-control returnSlug" id="articles_slug" name="articles_slug" placeholder="" value="{{ data.getSlug }}"/>
                </div>
                <div class="form-group">
                    <label>{{ LANG.t('articles_categories_id',"Danh mục") }} <small class="label bg-red">{{ LANG.t('articles_required', 'Bắt buộc') }}</small></label>
                    {% set catprefix = 'articles_' %}
                    {% include 'Category/checklist.tpl' %}
                </div>
                <div class="form-group">
                    <label for="articles_intro">{{ LANG.t('articles_intro','Intro') }}</label>
                    <textarea rows="3" class="form-control" id="articles_intro" name="articles_intro" placeholder="">{{ data.getIntro }}</textarea>
                </div>
                <div class="form-group">
                    <label for="articles_content">{{ LANG.t('articles_content','Nội dung') }}</label>
                    <textarea rows="3" class="form-control vcms-rte" id="articles_content" name="articles_content" placeholder="">{{ data.getContent }}</textarea>
                </div>
                <div class="form-group">
                    <label for="articles_title_tag">{{ LANG.t('articles_title_tag','Tag tiêu đề') }}</label>
                    <input type="text" class="form-control" id="articles_title_tag" name="articles_title_tag" placeholder="" value="{{ data.getTitleTag }}"/>
                </div>
                <div class="form-group">
                    <label for="articles_keyword">{{ LANG.t('articles_keyword','Từ khóa') }}</label>
                    <input type="text" class="form-control" id="articles_keyword" name="articles_keyword" placeholder="" value="{{ data.getKeyword }}"/>
                </div>
                <div class="form-group">
                    <label for="articles_description">{{ LANG.t('articles_description','Mô tả') }}</label>
                    <textarea rows="3" class="form-control" id="articles_description" name="articles_description" placeholder="">{{ data.getDescription }}</textarea>
                </div>
                <div class="row">
                    <div class="col-xs-4"><label>{{ LANG.t('articles_status','Trạng thái') }}</label>
                        <div class="checkbox">
                            <input type="hidden" name="articles_status" value="0">
                            <input type="checkbox" id="articles_status" name="articles_status" class="minimal" value="1" {% if not data or data.getStatus %} checked {% endif %}> {{ LANG.t('articles_active',"Kích hoạt") }}
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.box-body -->
            {% if data.getId %}<input type="hidden" id="articles_id" name="articles_id" value="{{ data.getId }}" />{% endif %}
            {% if categoryData.getId %}<input type="hidden" id="category_data_id" name="category_data_id" value="{{ categoryData.getId }}" />{% endif %}
            <div class="box-footer">
                <button type="submit" class="btn btn-primary">{{ LANG.t('articles_save','Lưu') }}</button>
                <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL }}'">{{ LANG.t('articles_cancel',"Bỏ qua") }}</button>
            </div>
            <!-- /.box-footer-->
        </form>
    </div>
    <!-- /.box -->
    </hasperm>
</div>
{% endperm %}
<div class="col-md-6">
    <div class="box box-info">
        <div class="box-header with-border">
            <form action="{{ MODULE_URL }}search" method="post">
            <div class="row">
                <div class="col-md-3"><i class="fa fa-search text-light-blue"></i>
                <h3 class="box-title">
                    {{ LANG.t('articles_search_title','Tìm kiếm') }}
                </h3>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-sm-6">
                    <input id="search_title" name="search_title" type="text" class="form-control" placeholder="{{ LANG.t('articles_search_title_placeholder',"Nhập vào tiêu đề") }}" />
                </div>
                <div class="col-sm-2">
                    <button type="submit" class="btn btn-primary">
                    {{ LANG.t('articles_search',"Tìm") }}
                    </button>
                </div>
            </div>
            </div>
        </div>
            </form>
        </div>
    </div>
    <form action="{{ MODULE_URL }}MultiUpdate" method="post">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{{ LANG.t('articles_list',"Danh sách Bài viết") }}</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <table id="treetable" class="table table-responsive table-hover table-striped">
                <tr>
                    {% hasperm 'article/edit' %}
                    <th style="width: 20px"><hasperm><input name="chkAll" class="minimal" type="checkbox"></hasperm></th>
                    {% endperm %}
                    <th>ID</th>
                    <th>{{ LANG.t('articles_title',"Tiêu đề") }}</th>
                    {% hasperm 'article/edit' %}
                    <th style="width: 100px"><hasperm>{{ LANG.t('global_order',"Thứ tự") }}</hasperm></th>
                    <th style="width: 80px"><hasperm>{{ LANG.t('articles_status',"Trạng thái") }}</hasperm></th>
                    <th style="width: 40px"><hasperm>{{ LANG.t('global_file', 'File') }}</hasperm></th>
                    <th style="width: 40px"><hasperm>{{ LANG.t('articles_edit',"Sửa") }}</hasperm></th>
                    {% endperm %}
                    {% hasperm 'article/delete' %}
                    <th style="width: 40px"><hasperm>{{ LANG.t('articles_delete',"Xoá") }}</hasperm></th>
                    {% endperm %}
                </tr>
                {% for key, row in list %}
                    <tr>
                        {% hasperm 'nolock' 'article/edit' %}
                        <td>
                            <hasperm>
                            <input name="chkId[]" class="minimal chk_file_types_item" type="checkbox" value="{{ row.getId }}">
                            </hasperm>
                        </td>
                        {% endperm %}
                        <td>{{ row.getId }}</td>
                        <td><a href="#" id="articles_title" class="editableText" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getTitle }}" data-url="{{ MODULE_URL }}updateField" href="javascript:;">{{ row.getTitle }}</a></td>
                        {% hasperm 'nolock' 'article/edit' %}
                        <td>
                            <hasperm>
                            <input name="chkOrder[]" type="text" class="form-control" value="{{ row.getOrder }}" />
                            <input name="hdId[]" type="hidden" class="form-control" value="{{ row.getId }}" />
                            </hasperm>
                        </td>
                        <td id="td-{{ row.getId }}">
                            <hasperm>
                            {% if row.getStatus %}
                            <a href="javascript:setStatus({{ row.getId }},'disable')" title="{{ LANG.t('global_btn_active',"Trạng thái đang bật, bấm vào đây để TẮT") }}"><i class="fa fa-2x fa-toggle-on"></i></a>
                            {% else %}
                            <a href="javascript:setStatus({{ row.getId }},'enable')" title="{{ LANG.t('global_btn_disable',"Trạng thái đang tắt, bấm vào đây để BẬT") }}"><i class="fa fa-2x fa-toggle-off"></i></a>
                            {% endif %}
                            </hasperm>
                        </td>
                        <td>
                            <hasperm>
                            <a href="{{ REQUEST.r }}file/popup/image/Article/{{ row.getId }}" data-popup="vsbox" data-type="iframe" data-title="{{ LANG.t('file_list', 'Danh sách file') }}" title="{{ LANG.t('file_list', 'Danh sách file') }}"><i class="fa fa-2x fa-file-photo-o">&nbsp;</i></a>
                            </hasperm>
                        </td>
                        <td><hasperm><a href="{{ MODULE_URL }}edit/{{ row.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></hasperm></td>
                        {% endperm %}
                        {% hasperm 'nolock' 'article/delete' %}
                        <td><hasperm><a data-objact="delete" data-objname="{{ row.getTitle }}" data-objid="{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></hasperm></td>
                        {% endperm %}
                    </tr>
                {% endfor %}
            </table>
        </div>
        <!-- /.box-body -->
        <div class="box-footer">
            {% hasperm 'article/edit' %}
            <hasperm>
            <div class="btn-group">
                <button name="action_multi_change_order" class="btn btn-info" type="submit" value="1" title="{{ LANG.t('global_button_order_title', "Cập nhật thứ tự") }}"><i class="fa fa-sort-numeric-asc"></i> {{ LANG.t('global_button_order', "Sắp xếp") }}</button>
                <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{{ LANG.t('global_button_delete_title', "Xóa hết các mục đã chọn") }}"><i class="fa fa-remove"></i> {{ LANG.t('global_button_delete', "Xóa") }}</button>
            </div>
            </hasperm>
            {% endperm %}
            {% include 'partials/paging.tpl' %}
        </div>
    </div>
    <!-- /.box -->
    </form>
    </div>
{% endblock %}
{% block custom_js %}
{% include 'partials/rte.tpl' %}
{% include 'partials/filer.tpl' %}
{% include 'partials/setStatus.tpl' %}
{% include 'partials/editable.tpl' %}
{% include 'partials/confirm.tpl' %}
{% if not edit %}
{% include 'partials/slug.tpl' %}
{% endif %}
<script type="text/javascript">
jQuery(function ($) {
    $(document).ready(function() {
        checkAll();
        $("#frm").validate({
            rules: {
                articles_title: {
                    required: true
                },
                articles_slug: {
                    required: true
                },
                articles_categories_id: {
                    required: true
                }
            }
        });
    });
});
</script>
{% endblock custom_js %}
