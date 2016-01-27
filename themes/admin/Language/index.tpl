{% extends 'layout.tpl' %}
{% block custom_css %}
<!-- Bootstrap-Iconpicker -->
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap-iconpicker/css/bootstrap-iconpicker.min.css"/>
{% endblock %}
{% block header %}{{ LANG.t('language_index_header',"Quản lý ngôn ngữ") }} {% endblock %}
{% block body %}
    <div class="row">
        <div class="col-md-6">
            <div class="box box-info">
                <div class="box-header with-border">
                    {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
                    {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
                    <h3 class="box-title">{% if not edit %}{{ LANG.t('language_create',"Tạo Ngôn Ngữ Mới") }}
                        {% else %}{{ LANG.t('language_create',"Chỉnh Sửa Ngôn Ngữ: ") }}<b>{{ language.getName }}</b>{% endif %}
                    </h3>
                </div>
                <div class="box-body">
                    <form action="{{ MODULE_URL }}{% if not edit %}index{% else %}edit{% endif %}" method="post">
                    {% if language.getId %}<input type="hidden" name="languages_id" value="{{ language.getId }}" />{% endif %}
                    <div class="form-group">
                        <label>{{ LANG.t('language_name',"Ngôn ngữ") }}</label>
                        <input type="text" class="form-control" name="languages_name" value="{{ language.getName }}" />
                        <p class="help-block">{{ LANG.t('language_name_help',"Tên ngôn ngữ bằng tiếng Anh. Ví dụ: English, Vietnamese, Japanese, Chinese...") }}</p>
                    </div>
                    <div class="form-group">
                        <label>{{ LANG.t('language_code',"Mã ngôn ngữ") }}</label>
                        <input type="text" class="form-control" name="languages_code" value="{{ language.getCode }}" />
                        <p class="help-block">{{ LANG.t('language_code_help',"Mã ngôn ngữ theo chuẩn quốc tế. Ví dụ: en, vi,...") }}</p>
                    </div>
                    <div class="form-group">
                        <label>{{ LANG.t('language_native',"Tên theo ngôn ngữ") }}</label>
                        <input type="text" class="form-control" name="languages_native" value="{{ language.getNative }}" />
                        <p class="help-block">{{ LANG.t('language_native_help',"Tên ngôn ngữ theo ngôn ngữ đó. Ví dụ: English, Tiếng Việt,...") }}</p>
                    </div>
                    <div class="form-group">
                        <label>{{ LANG.t('language_status',"Trạng thái") }}</label>
                            <div class="checkbox">
                              <input class="minimal" type="checkbox" name="admin_menus_status"{% if language.getStatus %} checked{% endif %}> {{ LANG.t('language_active',"Kích hoạt") }}
                          </div>
                    </div>
                </div>
                    <div class="box-footer">
                        <button type="submit" name="submit" class="btn btn-primary">
                            {% if not edit %}{{ LANG.t('language_add_btn',"Thêm mới") }}
                            {% else %}{{ LANG.t('language_edit_btn',"Sửa") }}{% endif %}
                        </button>
                        {% if not edit %}<button type="reset" class="btn btn-default pull-right">{{ LANG.t('language_cancel_btn',"Bỏ qua") }}</button>
                        {% else %}<button type="submit" name="cancel" value="1" class="btn btn-default pull-right">{{ LANG.t('language_cancel_btn',"Bỏ qua") }}</button>{% endif %}
                    </div>
                </form>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box box-info">
                    <div class="box-header width-border">
                        <i class="fa fa-bars text-light-blue"></i>
                        <h3 class="box-title">{{ LANG.t('language_current_list',"Danh Sách Menu") }}</h3>
                    </div>
                    <div class="box-body no-padding">
                        <table class="table">
                            <tr>
                            <th>{{ LANG.t('language_name') }}</th>
                            <th style="width: 40px">{{ LANG.t('language_edit_action',"Sửa") }}</th>
                            <th style="width: 40px">{{ LANG.t('language_delete_action',"Xoá") }}</th>
                        </tr>
                        {% for language in languages %}<tr>
                            <td><b>{{ menu.getTitle() }}</b></td>
                            <td><a href="{{ MODULE_URL }}edit/{{ menu.getId() }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                            <td><a href="{{ MODULE_URL }}delete/{{ menu.getId() }}"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                            </tr>
                            {% if menu.hasChild() %}
                                {% for childmenu in menu.getChildren() %}<tr>
                                    <td><i class="fa fa-angle-double-right">&nbsp;</i> {{ childmenu.getTitle() }}</td>
                                    <td><a href="{{ MODULE_URL }}edit/{{ childmenu.getId() }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                                    <td><a href="{{ MODULE_URL }}delete/{{ childmenu.getId() }}"><i class="text-red fa fa-2x fa-close">&nbsp;</i></a></td>
                                </tr>{% endfor %}
                            {% endif %}
                        {% endfor %}
                    </div>
                </div>
            </div>
        </div>

{% endblock %}
{% block custom_js %}
<!-- Bootstrap-Iconpicker Iconset for Font Awesome -->
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}bootstrap-iconpicker/js/iconset/iconset-fontawesome-4.2.0.min.js"></script>
<!-- Bootstrap-Iconpicker -->
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}bootstrap-iconpicker/js/bootstrap-iconpicker.min.js"></script>
<script type="text/javascript">
    $('#admin_menus_icon').on('change',function(e) { $('input[name=admin_menus_icon').val(e.icon); });
</script>
{% endblock %}
