{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('helper_index_header',"Quản lý hướng dẫn") }} {% endblock %}
{% block body %}
<div class="col-md-4">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{{ LANG.t('helper_current_list',"Danh sách hướng dẫn") }}</h3>
        </div>
        <div class="box-body table-responsive no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th>{{ LANG.t('helper_title') }}</th>
                    <th>{{ LANG.t('helper_status',"Trạng thái") }}</th>
                    <th style="width: 40px">{{ LANG.t('helper_edit_action',"Sửa") }}</th>
                    <th style="width: 40px">{{ LANG.t('helper_delete_action',"Xoá") }}</th>
                </tr>
                {% for helper in helpers %}<tr>
                    <td>{% if helper.isRoot %}<b>{{ helper.getTitle }}</b>
                        {% else %}<i class="fa fa-angle-double-right">&nbsp;</i>{{ helper.getTitle }}{% endif %}
                    </td>
                    <td id="td-{{ helper.getId }}">{% if helper.getStatus %}<a href="javascript:setStatus({{ helper.getId }},'disable')" title="{{ LANG.t('global_btn_active',"Trạng thái đang bật, bấm vào đây để TẮT") }}"><i class="fa fa-2x fa-toggle-on">
                        {% else %}<a href="javascript:setStatus({{ helper.getId }},'enable')" title="{{ LANG.t('global_btn_disable',"Trạng thái đang tắt, bấm vào đây để BẬT") }}"><i class="fa fa-2x fa-toggle-off">{% endif %}</i></a></td>
                    <td><a href="{{ MODULE_URL }}edit/{{ helper.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                    <td><a data-objact="delete" data-objname="{{ helper.getTitle }}" data-objid="{{ helper.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                    </tr>
                {% endfor %}
            </table>
        </div>
    </div>
</div>
<div class="col-md-8">
    <div class="box box-info">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">{% if not edit %}{{ LANG.t('helper_create',"Tạo Nội Dung Hướng Dẫn Mới") }}
                {% else %}{{ LANG.t('helper_edit',"Chỉnh Nội Dung Hướng Dẫn") }}{% endif %}
            </h3>
        </div>
        <div class="box-body">
            <form action="{{ MODULE_URL }}{% if not edit %}index{% else %}edit{% endif %}" method="post">
            {% if helperdata.getId %}<input type="hidden" name="helpers_id" value="{{ helperdata.getId }}" />{% endif %}
            <div class="form-group">
                <label>{{ LANG.t('helper_title',"Tiêu đề") }}</label>
                <input type="text" class="form-control" name="helpers_title" value="{{ helperdata.getTitle }}" />
            </div>
            <div class="form-group">
                <label>{{ LANG.t('helper_path',"Đường dẫn") }}</label>
                <input type="text" class="form-control" name="helpers_path" value="{{ helperdata.getPath }}" />
                <p class="help-block">{{ LANG.t('helper_path_help',"Nhập vào đường dẫn bắt đầu bằng tên Controller. Ví dụ: Adminmenu/index") }}</p>
            </div>
            <div class="form-group">
                <label>{{ LANG.t('helper_content',"Nội dung") }}</label>
                <textarea class="vcms-rte" name="helpers_content">{{ helperdata.getContent }}</textarea>
            </div>
        </div>
        <div class="box-footer">
            <button type="submit" name="submit" class="btn btn-primary">
                {% if not edit %}{{ LANG.t('helper_add_btn',"Thêm mới") }}
                {% else %}{{ LANG.t('helper_edit_btn',"Sửa") }}{% endif %}
            </button>
            {% if not edit %}<button type="reset" class="btn btn-default pull-right">{{ LANG.t('helper_cancel_btn',"Bỏ qua") }}</button>
            {% else %}<button type="submit" name="cancel" value="1" class="btn btn-default pull-right">{{ LANG.t('helper_cancel_btn',"Bỏ qua") }}</button>{% endif %}
        </div>
        </form>
    </div>
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
{% include 'partials/setStatus.tpl' %}
{% include 'partials/rte.tpl' %}
{% endblock %}
