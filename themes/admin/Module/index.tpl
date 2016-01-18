{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('module_index_header',"Quản lý module") }} {% endblock %}
{% block body %}
<div class="box box-info{% if not edit %} collapsed-box{% endif %}">
    <div class="box-header with-border">
        <i class="fa fa-plus-circle text-light-blue"></i>
        <h3 class="box-title">
            {% if not edit %}{{ LANG.t('module_quick_create_new',"Tạo nhanh module mới") }}
            {% else %}{{ LANG.t('module_edit',"Chỉnh sửa module:") }} <b>{{ moduledata.modules_title }}</b>{% endif %}
        </h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-{% if not edit %}plus{% else %}minus{% endif %}"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
        </div>
    </div>
    <div class="box-body">
        <div class="row">
        <form action="{{ MODULE_URL }}{% if not edit %}index{% else %}edit{% endif %}" method="post">
            {% if moduledata.modules_id %}<input type="hidden" name="modules_id" value="{{ moduledata.modules_id }}" />{% endif %}
        <div class="col-md-4">
            <div class="form-group">
                <div class="row">
                    <label class="col-sm-2 control-label">{{ LANG.t('module_title',"Tên") }}</label>
                <div class="col-sm-10">
                    <input name="modules_title" value="{{ moduledata.modules_title }}" type="text" class="form-control" />
                    <p class="help-block">{{ LANG.t('module_title_help',"Ví dụ: Quản lý sản phẩm.") }}</p>
                </div>
            </div>
            </div>
            <div class="form-group">
                <div class="row">
                <label class="col-sm-2 control-label">{{ LANG.t('module_class',"Lớp") }}</label>
                <div class="col-sm-10">
                    <input name="modules_class" value="{{ moduledata.modules_class }}" type="text" class="form-control"{% if edit %} disabled{% endif %} />
                    <p class="help-block">{{ LANG.t('module_class_help',"Ví dụ: product. Chỉ cho phép chữ cái và số.") }}</p>
                </div>
            </div>

            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <div class="row">
                    <label class="col-sm-2 control-label">{{ LANG.t('module_parent',"Lớp cha") }}</label>
                    <div class="col-sm-10">
                        <select name="modules_parent_class" class="form-control"{% if edit %} disabled{% endif %}>
                            <option value="0">{{ LANG.t('module_parent_root',"Không kế thừa") }}</option>
                            {% for key, module in modules %}
                            <option value="{{ module.getClass }}"{% if module.getClass == moduledata.modules_parent_class %} selected{% endif %}>{{ module.getTitle }}</option>
                            {% endfor %}
                        </select>
                        <p class="help-block">{{ LANG.t('module_parent_help',"Chọn class cha kế thừa.") }}</p>
                    </div>
            </div>
        </div>
        <div class="form-group"><div class="row">
            <label class="col-sm-2 control-label">{{ LANG.t('module_status',"Trạng thái") }}</label>
            <div class="checkbox col-sm-10">
                  <label><input class="minimal" type="checkbox" name="modules_status"{% if moduledata.modules_status %} checked{% endif %}> {{ LANG.t('module_active',"Kích hoạt") }}</label>
                  <label><input class="minimal" type="checkbox" name="modules_is_admin"{% if moduledata.modules_is_admin %} checked{% endif %}> {{ LANG.t('module_admin',"Admin") }}</label>
                  <label><input class="minimal" type="checkbox" name="modules_is_public"{% if moduledata.modules_is_public %} checked{% endif %}> {{ LANG.t('module_public',"Public") }}</label>
            </div>
        </div></div>
    </div>
        <div class="col-md-4">
        <div class="form-group">
            <label class="col-sm-2 control-label">{{ LANG.t('module_description',"Mô tả") }}</label>
            <div class="col-sm-10">
            <textarea name="modules_description" class="form-control" row="5">{{ moduledata.modules_description }}</textarea></div>
            <p class="help-block">&nbsp;</p>
        </div>
        <div class="form-group"><div class="row">
            <div class="col-sm-12">
                <button type="submit" class="btn btn-primary pull-right">
                    {% if not edit %}{{ LANG.t('module_add_btn',"Tạo") }}
                    {% else %}{{ LANG.t('module_edit_btn',"Sửa") }}{% endif %}
                </button>
                {% if not edit %}<button type="reset" class="btn btn-default pull-right">{{ LANG.t('module_cancel_btn',"Bỏ qua") }}</button>
                {% else %}<button type="submit" name="cancel" value="1" class="btn btn-default pull-right">{{ LANG.t('module_cancel_btn',"Bỏ qua") }}</button>{% endif %}
            </div></div>
        </div>
        </div>
    </div></form></div>
</div><div class="row">
{% for key, module in modules %}
        <div class="col-md-4">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title">{{ module.getTitle }} - v{{ module.getVersion }}</h3>
                    <div class="box-tools pull-right">
                        {% if module.isUpToDate %}<a href="#" title="{{ LANG.t('module_is_uptodate',"Module này đã được cập nhật mới nhất") }}"><i class="fa text-green fa-check"></i></a>
                        {% else %}<a title="{{ LANG.t('module_not_uptodate','Module này cần được cập nhật') }}" href="{{ MODULE_URL }}upgrade/{{ module.getId }}"><i class="text-red fa fa-refresh"></i></a>{% endif %}
                        <a href="{{ MODULE_URL }}edit/{{ module.getId }}" title="{{ LANG.t('module_edit','Chỉnh sửa') }}"><i class="fa fa-edit"></i></a>
                        <a title="{{ LANG.t('module_setting','Cấu hình') }}" href="{{ module.getSettingURL }}"><i class="fa fa-cog"></i></a>
                    </div>
                </div>
                <div class="box-body">
                    {{ module.getDescription }}
                </div>
                <div class="box-footer">
                    <div class="row">
                        <div class="col-xs-4">
                            {% if module.isAdmin() %}<a href="{{ MODULE_URL }}disableadmin/{{ module.getId }}" title="{{ LANG.t('module_disable_admin','Tắt Admin') }}"><i class="fa fa-toggle-on"></i></a>
                            {% else %}<a href="{{ MODULE_URL }}enableadmin/{{ module.getId }}" title="{{ LANG.t('module_enable_admin','Bật Admin') }}"><i class="fa fa-toggle-off"></i></a>{% endif %}
                            <label>{{ LANG.t('module_admin') }}</label>
                        </div>
                        <div class="col-xs-4">
                            {% if module.isPublic() %}<a href="{{ MODULE_URL }}disablepublic/{{ module.getId }}" title="{{ LANG.t('module_disable_public','Tắt Public') }}"><i class="fa fa-toggle-on"></i></a>
                            {% else %}<a href="{{ MODULE_URL }}enablepublic/{{ module.getId }}" title="{{ LANG.t('module_enable_public','Bật Public') }}"><i class="fa fa-toggle-off"></i></a>{% endif %}
                            <label>{{ LANG.t('module_public') }}</label>
                        </div>
                        <div class="col-xs-4">
                            {% if module.isActive() %}<a href="{{ MODULE_URL }}disable/{{ module.getId }}" title="{{ LANG.t('module_disable_status','Tắt') }}"><i class="fa fa-toggle-on"></i></a>
                            {% else %}<a href="{{ MODULE_URL }}enable/{{ module.getId }}" title="{{ LANG.t('module_enable_status','Bật') }}"><i class="fa fa-toggle-off"></i></a>{% endif %}
                            <label>{{ LANG.t('module_status') }}</label>
                        </div>
                </div>
                </div>
            </div>
        </div>

{% endfor %}</div>
{% endblock %}
