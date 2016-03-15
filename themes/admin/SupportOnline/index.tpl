{% extends 'layout.tpl' %}
{% block header %}
    {{ LANG.t('supportonline_index_header',"Hỗ Trợ Trực Tuyến") }}
{% endblock header %}
{% block body %}
<div class="row">
    <div class="col-md-12">
        <a href="{{ MODULE_URL }}create" class="btn btn-primary" title="{{ LANG.t('global_add',"Thêm mới") }}">
            {{ LANG.t('global_add',"Thêm mới") }}
        </a>
        <form action="{{ MODULE_URL }}MultiUpdate" method="post">
        <div class="box box-default">
            <div class="box-header width-border">
                <i class="fa fa-bars text-light-blue"></i>
                <h3 class="box-title">{{ LANG.t(REQUEST.vs(0) ~ '_list_title',"Danh sách tài khoản hỗ trợ trực tuyến") }}</h3>
            </div>
            <div class="box-body table-responsive no-padding">
                <table class="table table-responsive table-hover table-striped">
                    <tr>
                        <th style="width: 20px"><input name="chkAll" class="minimal" type="checkbox"></th>
                        <th>{{ LANG.t('global_name', 'Tên') }}</th>
                        <th>{{ LANG.t('global_category', 'Danh mục') }}</th>
                        <th style="width: 100px">{{ LANG.t('global_order',"Thứ tự") }}</th>
                        <th style="width: 100px">{{ LANG.t('global_status',"Trạng thái") }}</th>
                        <th style="width: 40px">{{ LANG.t('global_edit',"Sửa") }}</th>
                        <th style="width: 40px">{{ LANG.t('global_delete',"Xoá") }}</th>
                    </tr>
                    {% for so in items %}
                        <tr>
                            <td>
                                <input name="chkId[]" class="minimal chk_file_types_item" type="checkbox" value="{{ type.getId }}">
                            </td>
                            <td>{{ so.getName }}</td>
                            <td>{{ listCategory[so.getCategoriesId].getTitle }}</td>
                            <td>
                                <input name="chkOrder[]" type="text" class="form-control" value="{{ so.getOrder }}" />
                                <input name="hdId[]" type="hidden" class="form-control" value="{{ so.getId }}" />
                            </td>
                            <td id="td-{{ so.getId }}">{% if so.getStatus %}<a href="javascript:setStatus({{ so.getId }},'disable')" title="{{ LANG.t('adminmenu_btn_active',"Menu này đang được bật, bấm vào đây để TẮT") }}"><i class="fa fa-2x fa-toggle-on">
                                {% else %}<a href="javascript:setStatus({{ so.getId }},'enable')" title="{{ LANG.t('adminmenu_btn_disable',"Menu này đang tắt, bấm vào đây để BẬT") }}"><i class="fa fa-2x fa-toggle-off">{% endif %}</i></a>
                            </td>
                            <td>
                                <a href="{{ MODULE_URL }}edit/{{ so.getId() }}">
                                    <i class="fa fa-2x fa-edit">&nbsp;</i>
                                </a>
                            </td>
                            <td>
                                <a data-objact="delete" data-objname="{{ so.getName }}" data-objid="{{ so.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a>
                            </td>
                        </tr>
                    {% endfor %}
                </table>
            </div>
            <div class="box-footer">
                <div class="btn-group">
                <button name="action_multi_change_order" class="btn btn-info" type="submit" value="1" title="{{ LANG.t('global_button_order_title', "Cập nhật thứ tự") }}"><i class="fa fa-sort-numeric-asc"></i> {{ LANG.t('global_button_order', "Sắp xếp") }}</button>
                <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{{ LANG.t('global_button_delete_title', "Xóa hết các mục đã chọn") }}"><i class="fa fa-remove"></i> {{ LANG.t('global_button_delete', "Xóa") }}</button>
            </div>
            </div>
        </div>
        </form>
    </div><!-- .col-md-12 -->
</div><!-- .row -->
{% endblock %}
{% block custom_js %}
{% include 'partials/setStatus.tpl' %}
{% include 'partials/confirm.tpl' %}
<script type="text/javascript">
checkAll();
</script>
{% endblock %}