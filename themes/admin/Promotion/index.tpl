{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('promotion_index_header',"Quản Lý Sự Kiện") }} {% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang promotion_list = 'Danh sách chương trình' %}</h3>
            <div class="pull-right">
                <a href="{{ MODULE_URL }}create{{ REQUEST.get('page')?'&page=' ~ REQUEST.get('page') }}" class="btn btn-info">
                    {% lang promotion_btn_create = "Thêm mới" %}
                </a>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <form action="{{ MODULE_URL }}" method="post">
            <div class="picker-container pull-right col-md-11">
                <div class="row">
                    <div class="col-md-4">
                        <input id="search_title" name="title" type="text" class="form-control"
                        placeholder="{% lang noedit promotion_search_title_placeholder = 'Nhập vào tiêu đề' %}" value="{{ REQUEST.get('title') }}" />
                    </div>
                    <div class="col-md-2">
                        <select id="search-type" name="type" class="form-control vsselect">
                            <option value="0">{% lang promotion_type = "Loại chương trình" %}</option>
                            {% for value,text in constant("VSPromotionType::TYPE") %}
                            {% if SETTING.s('promotion_enable_type_'~value, 1) %}
                            <option value="{{ value }}"{% if promotion.getType==value %} selected{% endif %}>{{ LANG.t('promotion_type_'~value,text) }}</option>
                            {% endif %}
                            {% endfor %}
                        </select>
                    </div>
                    <div class="col-md-2">
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-calendar"></i>
                            </div>
                            <input id="search_from" readonly name="from" type="text" class="form-control datepicker" value="{{ REQUEST.get('from') }}"/>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-calendar"></i>
                            </div>
                            <input id="search_to" readonly name="to" type="text" class="form-control datepicker" value="{{ REQUEST.get('to') }}"/>
                        </div>
                    </div>
                    <div class="col-md-2 text-right">
                        <div class="btn-group">
                            <button type="submit" class="btn btn-primary">
                            {% lang promotion_btn_filter = 'Lọc' %}
                            </button>
                            <button id="btn-filter-more" type="button" class="btn btn-default">
                            {% lang promotion_btn_filter_more = "Thêm" %}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            </form>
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
                            <a title="{% lang noedit global_sort_by_this_column = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}index&sort=id{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                            ID</a>
                        </th>
                        <th class="sorting">
                            <a title="{% lang noedit global_sort_by_this_column = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}index&sort=title{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                            {% lang promotion_title = 'Tiêu đề' %}</a>
                        </th>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_type_promotion', 1) %}
                            <th>
                                <a title="{% lang noedit global_sort_by_this_column = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}index&sort=type{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                                    {% lang promotion_type = 'Loại chương trình' %}
                                </a>
                            </th>
                        {% endif %}
                        <th style="width: 110px">
                            <a title="{% lang noedit global_sort_by_this_column = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}index&sort=start{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                                {% lang promotion_start_datetime = 'Ngày bắt đầu' %}
                            </a>
                        </th>
                        <th style="width: 110px">
                            <a title="{% lang noedit global_sort_by_this_column = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}index&sort=end{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                                {% lang promotion_end_datetime = 'Ngày kết thúc' %}
                            </a>
                        </th>
                        <th style="width: 100px">
                            <a title="{% lang noedit global_sort_by_this_column = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}index&sort=start{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                                {% lang promotion_value = "Giá trị" %}
                            </a>
                        </th>
                        <th style="width: 80px">{% lang promotion_status = 'Trạng thái' %}</th>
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
                            <a title="{% lang noedit promotion_edit_hint = "Bấm vào đây để chỉnh sửa tiêu đề" %}"
                            data-name="title" class="editable-text" data-type="text" data-pk="{{ row.getId }}"
                            data-value="{{ row.getTitle }}" data-url="{{ MODULE_URL }}updateField" href="javascript:void(0);">
                            {{ row.getTitle }}</a>
                        </td>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_type_promotion', 1) %}
                            <td>
                                {{ LANG.t('promotion_type_'~row.getType,promotionTypes[row.getType]) }}
                                {% if row.getType == constant("VSPromotionType::COUPON_CODE") %}
                                    {% if row.typeEntity.getType == constant("VSPromotionCouponCodeType::PRIVATE_CODE") %}
                                    <a title="{% lang noedit promotion_export_users = "Tải sanh sách thành viên" %}" class="btn btn-xs btn-info" href="{{ MODULE_URL }}export/{{row.getId}}"><i class="fa fa-download"></i></a>
                                    {% endif %}
                                    <br /><b>{{ row.typeEntity.getCode }}</b>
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
                        <td id="td-{{ row.getId }}">
                            {% if row.getStatus %}
                            <a href="javascript:setStatus({{ row.getId }},'disable')" title="{% lang noedit global_btn_active = 'Trạng thái đang bật, bấm vào đây để TẮT' %}"><i class="fa fa-2x fa-toggle-on"></i></a>
                            {% else %}
                            <a href="javascript:setStatus({{ row.getId }},'enable')" title="{% lang noedit global_btn_disable = 'Trạng thái đang tắt, bấm vào đây để BẬT' %}"><i class="fa fa-2x fa-toggle-off"></i></a>
                            {% endif %}
                        </td>
                        <td><a title="{% lang promotion_btn_edit_hint = "Sửa nội dung bài này" %}" href="{{ MODULE_URL }}edit/{{ row.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                        <td><a title="{% lang promotion_btn_delete_hint = "Xoá bài này" %}" data-objact="delete" data-objname="{{ row.getTitle }}" data-objid="{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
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
{% include 'partials/filer.tpl' %}
{% include 'partials/setStatus.tpl' %}
{% include 'partials/editable.tpl' %}
{% include 'partials/confirm.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    initCheckAll('#form_multi_update_articles', '#chkAllArticles', '.chkArticle');
    $("#sticker").sticky({topSpacing: 60, zIndex: 999});
});
</script>
{% endblock custom_js %}
