{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('path_index_header',"Quản lý đường dẫn hệ thống") }} {% endblock %}
{% block custom_css %}
<style>
@media(min-width: 1377px){
    div.btn-padding {
        width: 100%;
        height: 25px;
    }
}
</style>
{% endblock %}
{% block body %}
<div class="col-md-12">
<div class="box box-info{% if not edit %} collapsed-box{% endif %}">
    <div class="box-header with-border">
        {% if not edit %}<i data-widget="collapse" class="fa fa-plus-circle text-light-blue"></i>
        {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
        <h3 class="box-title">{% if not edit %}{{ LANG.t('path_create',"Tạo Đường Dẫn Mới") }}
            {% else %}{{ LANG.t('path_edit',"Chỉnh Sửa Đường Dẫn") }}{% endif %}
        </h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-{% if not edit %}plus{% else %}minus{% endif %}"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
        </div>
    </div>
    <div class="box-body">
        <form action="{{ MODULE_URL }}{% if not edit %}index{% else %}edit{% endif %}" method="post">
        {% if pathdata.getId %}<input type="hidden" name="paths_id" value="{{ pathdata.getId }}" />{% endif %}
        <div class="col-md-5">
            <div class="form-group">
                <label>{{ LANG.t('path_real',"Đường dẫn thực") }}</label>
                <input type="text" class="form-control" name="paths_real" value="{{ pathdata.getReal }}" />
                <p class="help-block">{{ LANG.t('path_real_help',"Đường dẫn theo module hệ thống. Ví dụ: products/detail/123") }}</p>
            </div>
        </div>
        <div class="col-md-5">
            <div class="form-group">
                <label>{{ LANG.t('path_alias',"Đường dẫn ảo") }}</label>
                <input type="text" class="form-control" name="paths_alias" value="{{ pathdata.getAlias }}" />
                <p class="help-block">{{ LANG.t('path_alias_help',"Đường dẫn hiển thị. Lưu ý: Hệ thống sẽ tự động điều chỉnh nếu đường dẫn bị trùng lặp. Ví dụ: san-pham/ten-san-pham") }}</p>
            </div>
        </div>
        <div class="col-md-2">
            <div class="btn-padding"></div>
            <button type="submit" name="submit" class="btn btn-primary">
                {% if not edit %}{{ LANG.t('path_add_btn',"Thêm mới") }}
                {% else %}{{ LANG.t('path_edit_btn',"Sửa") }}{% endif %}
            </button>
            {% if not edit %}<button type="reset" class="btn btn-default">{{ LANG.t('path_cancel_btn',"Bỏ qua") }}</button>
            {% else %}<button type="submit" name="cancel" value="1" class="btn btn-default">{{ LANG.t('path_cancel_btn',"Bỏ qua") }}</button>{% endif %}
        </div>
    </div>
    </form>
    </div>
</div>
<div class="col-md-12">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{{ LANG.t('path_current_list',"Danh sách đường dẫn") }}</h3>
            <div class="col-md-6 pull-right">
                <form method="post" action="{{ MODULE_URL }}search">
                    <div class="col-md-2">
                        <label>{{ LANG.t('path_search',"Tìm kiếm") }}</label>
                    </div>
                    <div class="col-md-8">
                        <input name="keyword" type="text" class="form-control" placeholder="{{ LANG.t('path_search_placeholder',"Nhập vào đường dẫn") }}" />
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary">{{ LANG.t('path_btn_search',"Tìm") }}</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="box-body no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                <th style="width: 40px;">{{ LANG.t('path_id',"ID") }}</th>
                <th>{{ LANG.t('path_real') }}</th>
                <th>{{ LANG.t('path_alias') }}</th>
                <th style="width: 40px">{{ LANG.t('path_edit_action',"Sửa") }}</th>
                <th style="width: 40px">{{ LANG.t('path_delete_action',"Xoá") }}</th>
            </tr>
            {% for item in items %}<tr>
                <td>{{ item.getId }}</td>
                <td><a href="#" id="paths_real" class="editableText" data-type="text" data-pk="{{ item.getId }}" data-value="{{ item.getReal }}" data-url="{{ MODULE_URL }}updateField">{{ item.getReal }}</a></td>
                <td><a href="#" id="paths_alias" class="editableText" data-type="text" data-pk="{{ item.getId }}" data-value="{{ item.getAlias }}" data-url="{{ MODULE_URL }}updateField">{{ item.getAlias }}</a></td>
                <td><a href="{{ MODULE_URL }}edit/{{ item.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                <td><a href="{{ MODULE_URL }}delete/{{ item.getId }}"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                </tr>
            {% endfor %}
            </table>
        </div>
        <div class="box-footer">{% include 'partials/paging.tpl' %}</div>
    </div>
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/editable.tpl' %}
{% endblock %}
