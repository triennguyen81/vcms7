{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('language_index_header',"Quản lý ngôn ngữ") }} {% endblock %}
{% block body %}
    <div class="row">
        <div class="col-md-4">
            <div class="box box-info">
                <div class="box-header with-border">
                    {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
                    {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
                    <h3 class="box-title">{% if not edit %}{{ LANG.t('language_create',"Tạo Ngôn Ngữ Mới") }}
                        {% else %}{{ LANG.t('language_edit',"Chỉnh Sửa Ngôn Ngữ: ") }}<b>{{ languagedata.getName }}</b>{% endif %}
                    </h3>
                </div>
                <div class="box-body">
                    <form action="{{ MODULE_URL }}{% if not edit %}index{% else %}edit{% endif %}" method="post">
                    {% if languagedata.getId %}<input type="hidden" name="languages_id" value="{{ languagedata.getId }}" />{% endif %}
                    <div class="form-group">
                        <label>{{ LANG.t('language_name',"Ngôn ngữ") }}</label>
                        <input type="text" class="form-control" name="languages_name" value="{{ languagedata.getName }}" />
                        <p class="help-block">{{ LANG.t('language_name_help',"Tên ngôn ngữ bằng tiếng Anh. Ví dụ: English, Vietnamese,...") }}</p>
                    </div>
                    <div class="form-group">
                        <label>{{ LANG.t('language_code',"Mã ngôn ngữ") }}</label>
                        <input type="text" class="form-control" name="languages_code" value="{{ languagedata.getCode }}" />
                        <p class="help-block">{{ LANG.t('language_code_help',"Mã ngôn ngữ theo chuẩn quốc tế. Ví dụ: en, vi,...") }}</p>
                    </div>
                    <div class="form-group">
                        <label>{{ LANG.t('language_native',"Tên theo ngôn ngữ") }}</label>
                        <input type="text" class="form-control" name="languages_native" value="{{ languagedata.getNative }}" />
                        <p class="help-block">{{ LANG.t('language_native_help',"Tên ngôn ngữ theo ngôn ngữ đó. Ví dụ: Tiếng Việt,...") }}</p>
                    </div>
                    <div class="form-group">
                        <label>{{ LANG.t('language_status',"Trạng thái") }}</label>
                            <div class="checkbox">
                              <input class="minimal" type="checkbox" name="languages_status"{% if languagedata.getStatus %} checked{% endif %}> {{ LANG.t('language_active',"Kích hoạt") }}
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
            <div class="col-md-8">
                {% include 'Language/quicksearch.tpl' %}
                <div class="box box-info">
                    <div class="box-header width-border">
                        <i class="fa fa-bars text-light-blue"></i>
                        <h3 class="box-title">{{ LANG.t('language_current_list',"Danh Sách Ngôn Ngữ") }}</h3>
                    </div>
                    <div class="box-body no-padding">
                        <table class="table">
                            <tr>
                            <th>{{ LANG.t('language_name') }}</th>
                            <th>{{ LANG.t('language_code') }}</th>
                            <th>{{ LANG.t('language_native') }}</th>
                            <th>{{ LANG.t('language_imex',"Export/Import") }}</th>
                            <th>{{ LANG.t('language_status') }}</th>
                            <th style="width: 90px">{{ LANG.t('language_view_admin_action',"Xem Admin") }}</th>
                            <th style="width: 90px">{{ LANG.t('language_view_public_action',"Xem Public") }}</th>
                            <th style="width: 40px">{{ LANG.t('language_edit_action',"Sửa") }}</th>
                            <th style="width: 40px">{{ LANG.t('language_delete_action',"Xoá") }}</th>
                        </tr>
                        {% for language in languages %}<tr>
                            <td><a title="{{ LANG.t('language_view_public_title','Xem và chỉnh sủa ngôn ngữ Public') }}" href="{{ MODULE_URL }}viewpublic/{{ language.getId() }}">{{ language.getName }}</a></td>
                            <td>{{ language.getCode }}</td>
                            <td>{{ language.getNative }}</td>
                            <td><a href="{{ MODULE_URL }}export/{{ language.getId }}"<i class="fa fa-2x fa-arrow-circle-up text-green"></i></a> &nbsp;
                            <i class="fa fa-2x fa-arrow-circle-down text-green"></i></td>
                            <td id="td-{{ language.getId }}">{% if language.getStatus %}<a href="javascript:setStatus({{ language.getId }},'disable')" title="{{ LANG.t('language_btn_active',"Ngôn ngữ này đang hoạt động, bấm vào đây để TẮT") }}"><i class="fa fa-2x fa-toggle-on">
                                {% else %}<a href="javascript:setStatus({{ language.getId }},'enable')" title="{{ LANG.t('language_btn_disable',"Ngôn ngữ này không hoạt động, bấm vào đây để BẬT") }}"><i class="fa fa-2x fa-toggle-off">{% endif %}</i></a></td>
                            <td class="text-center"><a title="{{ LANG.t('language_view_admin_title','Xem và chỉnh sủa ngôn ngữ Admin') }}" href="{{ MODULE_URL }}viewadmin/{{ language.getId() }}"><i class="fa fa-2x fa-bars">&nbsp;</i></a></td>
                            <td class="text-center"><a title="{{ LANG.t('language_view_public_title','Xem và chỉnh sủa ngôn ngữ Public') }}" href="{{ MODULE_URL }}viewpublic/{{ language.getId() }}"><i class="text-green fa fa-2x fa-bars">&nbsp;</i></a></td>
                            <td><a href="{{ MODULE_URL }}edit/{{ language.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                            <td><a href="{{ MODULE_URL }}delete/{{ language.getId }}"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                            </tr>
                        {% endfor %}
                    </div>
                </div>
            </div>
        </div>
{% endblock %}
{% block custom_js %}
<script type="text/javascript">
function setStatus(languageId, status) {
    var url = '{{ MODULE_URL }}' + status;
    $.get(url,{ language_id: languageId})
    .done(function(data) {
        if(data == 'true') {
            var html = '';
            var msg = '';
            if(status=='disable') {
                msg = '{{ LANG.t('language_disable_success',"Tắt ngôn ngữ thành công") }}';
                html = '<a href="javascript:setStatus('+languageId+',\'enable\')" title="{{ LANG.t('language_btn_disable',"Ngôn ngữ này không hoạt động, bấm vào đây để BẬT") }}"><i class="fa fa-2x fa-toggle-off"></i></a>';
            }
            else {
                msg = '{{ LANG.t('language_enable_success',"Bật ngôn ngữ thành công") }}';
                html = '<a href="javascript:setStatus('+languageId+',\'disable\')" title="{{ LANG.t('language_btn_active',"Ngôn ngữ này đang hoạt động, bấm vào đây để TẮT") }}"><i class="fa fa-2x fa-toggle-on"></i></a>';
            }
            notie.alert(1,msg,3);
            $('#td-'+languageId).html(html);
        }
        else {
            notie.alert(3,data,3);
        }
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
}
</script>
{% endblock %}
