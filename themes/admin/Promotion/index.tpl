{% extends 'layout.tpl' %}
{% block custom_css %}
<style type="text/css">
#advanced-filter {
    margin-top: 15px;
    margin-bottom: 15px;
}
</style>
{% endblock %}
{% block header %}{{ LANG.t('promotion_index_header',"Quản Lý Sự Kiện") }} {% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang promotion_list = 'Danh sách chương trình' %}</h3>
            <div class="pull-right">
                {% hasperm 'full' %}
                <button data-toggle="modal" data-target="#modal-reset-path" class="btn btn-default" type="button" title="{% lang noedit path_reset_btn_title = 'Thiết lập lại đường dẫn' %}"><i class="fa fa-code-fork"></i></button>
                {% endperm %}
                <a href="{{ MODULE_URL }}create{{ REQUEST.get('page')?'&page=' ~ REQUEST.get('page') }}" class="btn btn-info">
                    {% lang promotion_btn_create = 'Thêm mới' %}
                </a>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            {% include 'Promotion/search.form.tpl' %}
            <form id="form_multi_update_articles" action="{{ MODULE_URL }}MultiUpdate" method="post">
            <div class="col-md-1">
                <div id="sticker">
                    <button name="action_multi_delete" class="btn btn-danger btn-multi" type="submit" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i></button>
                </div>
            </div>
            <table id="treetable" class="table dataTable table-responsive table-hover table-striped">
                <thead>
                    <tr>
                        <th style="width: 50px">
                            <div id="sticker" class="input-group">
                                <input name="chkAll" id="chkAllArticles" class="minimal" type="checkbox">
                            </div>
                        </th>
                        <th style="width: 80px">
                            <a title="{% lang noedit global_sort_by_this_column = 'Sắp xếp theo cột này' %}" href="{{ MODULE_URL }}index&sort=id{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                            ID</a>
                        </th>
                        <th class="sorting">
                            <a title="{% lang noedit global_sort_by_this_column = 'Sắp xếp theo cột này' %}" href="{{ MODULE_URL }}index&sort=title{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                            {% lang promotion_title = 'Tiêu đề' %}</a>
                        </th>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_type_promotion', 1) %}
                            <th>
                                <a title="{% lang noedit global_sort_by_this_column = 'Sắp xếp theo cột này' %}" href="{{ MODULE_URL }}index&sort=type{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                                    {% lang promotion_type = 'Loại chương trình' %}
                                </a>
                            </th>
                        {% endif %}
                        <th style="width: 110px">
                            <a title="{% lang noedit global_sort_by_this_column = 'Sắp xếp theo cột này' %}" href="{{ MODULE_URL }}index&sort=start{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                                {% lang promotion_start_datetime = 'Ngày bắt đầu' %}
                            </a>
                        </th>
                        <th style="width: 110px">
                            <a title="{% lang noedit global_sort_by_this_column = 'Sắp xếp theo cột này' %}" href="{{ MODULE_URL }}index&sort=end{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                                {% lang promotion_end_datetime = 'Ngày kết thúc' %}
                            </a>
                        </th>
                        <th style="width: 100px">
                            <a title="{% lang noedit global_sort_by_this_column = 'Sắp xếp theo cột này' %}" href="{{ MODULE_URL }}index&sort=value{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                                {% lang promotion_value = 'Giá trị' %}
                            </a>
                        </th>
                        <th style="width: 80px">
                            <a title="{% lang noedit global_sort_by_this_column = 'Sắp xếp theo cột này' %}" href="{{ MODULE_URL }}index&sort=status{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                                {% lang promotion_status = 'Trạng thái' %}
                            </a>
                        </th>
                        <th style="width: 40px">{% lang promotion_edit = 'Sửa' %}</th>
                        <th style="width: 40px">{% lang promotion_delete = 'Xoá' %}</th>
                    </tr>
                </thead>
                {% set promotionTypes = constant("VSPromotionType::TYPE") %}
                {% for key, row in promotions %}
                    <tr>
                        <td>
                            <input name="chkId[]" class="minimal chkArticle" type="checkbox" value="{{ row.getId }}">
                        </td>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_id', 1) %}
                            <td>{{ row.getId }}</td>
                        {% endif %}
                        <td>
                            <a title="{% lang noedit promotion_view_detail = 'Chi tiết, báo cáo về chương trình' %}" href="{{ MODULE_URL }}detail/{{ row.getId }}" class="btn btn-info btn-xs"><i class="fa fa-newspaper-o"></i></a> <a title="{% lang noedit promotion_edit_hint = 'Bấm vào đây để chỉnh sửa tiêu đề' %}"
                            data-name="title" class="editable-text" data-type="text" data-pk="{{ row.getId }}"
                            data-value="{{ row.getTitle }}" data-url="{{ MODULE_URL }}updateField" href="javascript:void(0);">
                            {{ row.getTitle }}</a>
                        </td>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_type_promotion', 1) %}
                            <td>
                                {{ LANG.t('promotion_type_'~row.getType,promotionTypes[row.getType]) }}
                                {% if row.getType == constant("VSPromotionType::COUPON_CODE") %}
                                    {% if row.typeEntity.getType == constant("VSPromotionCouponCodeType::PRIVATE_CODE") %}
                                        <a title="{% lang noedit promotion_export_users = 'Tải sanh sách thành viên' %}" class="btn btn-xs btn-info" href="{{ MODULE_URL }}export/{{row.getId}}"><i class="fa fa-download"></i></a>
                                    {% endif %}
                                    {% if row.typeEntity.getType != constant("VSPromotionCouponCodeType::MULTI_CODE") %}
                                        <br /><b>{{ row.typeEntity.getCode }}</b>
                                    {% endif %}
                                {% endif %}
                            </td>
                        {% endif %}
                        <td>{{ row.getStart|date('d/m/Y H:i:s') }}</td>
                        <td>{{ row.getEnd|date('d/m/Y H:i:s') }}</td>
                        <td class="text-right">{{ row.getValue|number_format }}
                            {% if row.getValueType==constant("VSPromotionValueType::FIXED") %}
                                {% lang promotion_value_type_fixed = 'đ' %}
                            {% else %}
                                {% lang promotion_value_type_percent = '%' %}
                            {% endif %}
                        </td>
                        <td>
                            <a class="vs-status" data-id="{{ row.getId }}" data-status={{ row.getStatus?'true':'false' }} href="#" title="{% if row.getStatus %}{% lang global_btn_status_enable = 'Trạng thái đang được bật, bấm vào đây để TẮT' %}{% else %}{% lang global_btn_status_disable = 'Trạng thái đang được tắt, bấm vào đây để BẬT' %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ row.getStatus?'on':'off' }}"></i></a>
                        </td>
                        <td><a title="{% lang promotion_btn_edit_hint = 'Sửa nội dung bài này' %}" href="{{ MODULE_URL }}edit/{{ row.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                        <td>
                            <a data-url="{{ MODULE_URL }}delete/{{ row.getId }}" data-id="{{ row.getId }}" data-title="{{ row.getTitle }}" data-toggle="modal" data-target="#modal-confirm" href="#" data-confirm-title="{% lang promotion_delete_confirm_title = 'Bạn có chắc muốn xoá chương trình này' %}" data-message="{% lang product_delete_message = 'Toàn bộ dữ liệu chương trình khuyến mãi sẽ bị xoá.' %}">
                                <i class="text-red fa-2x fa fa-close"></i>
                            </a>
                        </td>
                    </tr>
                {% endfor %}
            </table>
            </form>
        </div><!-- .box-body -->
        <div class="box-footer">
            {% include 'partials/paging.tpl' %}
        </div>
    </div><!-- .box -->
    </div>
{% endblock %}
{% block custom_js %}
{% include 'partials/daterange.picker.tpl' %}
{% include 'File/Input/container.js.tpl' %}
{% include 'partials/editable.tpl' %}
{% include 'partials/modal.confirm.tpl' %}
{% hasperm 'full' %}
{% include 'Article/modal.migrate.tpl' %}
{% include 'Path/reset.modal.tpl' %}
{% endperm %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script>
$vsAdmin.initCheckAll('#form_multi_update_articles', '#chkAllArticles', '.chkArticle');
$("#sticker").sticky({topSpacing: 60, zIndex: 999});

$('#btn-filter-more').click(function() {
    $('#advanced-filter').toggle('slow');
});
</script>
{% endblock custom_js %}
