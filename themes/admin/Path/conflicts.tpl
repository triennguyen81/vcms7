{% extends 'layout.tpl' %}
{% block custom_css %}
<style type="text/css">
table .alias { font-weight: bold; }
table .destination { font-weight: bold; color: #00a65a !important; }
</style>
{% endblock %}
{% block header %}{% lang path_index_header = 'Quản lý đường dẫn hệ thống' %} {% endblock %}
{% block body %}
<div class="col-lg-8 col-md-10">
    <form id="frm-conflict" method="post" action="{{ MODULE_URL }}conflict">
    <input type="hidden" name="input_real" value="{{ inputReal }}" />
    <input type="hidden" name="input_alias" value="{{ inputAlias }}" />
    <input type="hidden" name="back" value="{{ back }}" />
    <div class="box box-info">
        <div class="box-header with-border">
            <i class="fa fa-check-circle text-green"></i>
            <h3 class="box-title">{% lang path_confirm = 'Xác nhận chuyển hướng' %}</h3>
        </div>
        <div class="box-body">
            <div class="callout callout-info">
                <h4><i class="fa fa-info-circle"></i> {% lang path_input_header = 'Đường dẫn đã nhập' %}!</h4>
                <dl class="dl-horizontal">
                    <dt>{% lang path_input_real = 'Đường dẫn nguồn' %}:</dt>
                    <dd>{{ inputReal }}</dd>
                    <dt>{% lang path_input_alias = 'Đường dẫn đích' %}:</dt>
                    <dd>{{ inputAlias }}</dd>
                </dl>
            </div>
            <p>{% lang path_conflict_message = "Bạn đang muốn chuyển hướng từ <b class=\"text-red\">%s</b> đến <b class=\"text-green\">%s</b>. Tuy nhiên, hệ thống tìm thấy các đường dẫn đang bị xung đột. Vui lòng chọn phương án theo bảng bên dưới. Xem chú thích để hiểu thêm." inputReal inputAlias %}</p>
            <table class="table table-responsive table-hover table-striped">
                <thead>
                    <tr>
                        <th style="width: 50px">STT</th>
                        <th style="width: 50px">Loại</th>
                        <th style="max-width: 300px; min-width: 200px;">Nguồn</th>
                        <th style="max-width: 300px; min-width: 200px;">Alias</th>
                        <th style="max-width: 300px; min-width: 200px;">Đích</th>
                        <th style="width: 80px">Hiển thị</th>
                        <th style="width: 50px">Xử lý</th>
                    </tr>
                </thead>
                <tbody>
                    {% set langPath = "" %}
                    {% if not LANG.getContentLanguage.isDefault %}
                        {% set langPath = LANG.getContentLanguage.getCode~"/" %}
                    {% endif %}
                    {% set styles = {1: 'text-blue', 2: 'text-muted'} %}
                    {% for path in paths %}
                    <tr>
                        <td>{{ loop.index }}</td>
                        <td>{% if path.getRedirect == constant('VSPath::NON_REDIRECT') %}
                            <a title="{% lang noedit path_type_noredirect = 'Đích' %}" href="javascript:void();"><i class="fa text-green fa-crosshairs"></i></a>
                            {% else %}
                            <a title="{% lang noedit path_type_redirect = 'Chuyển hướng' %}" href="javascript:void();"><i class="fa text-aqua fa-arrow-circle-right"></i></a>
                            {% endif %}</td>
                        <td>
                            <a target="_blank" href="{{ ROOT_URL }}{{ langPath }}{{ PATH.getByReal(path.getReal,constant('VSPath::NON_REDIRECT')).getAlias }}"><i class="fa fa-external-link"></i></a>
                            {{ path.getReal }}
                        </td>
                        <td class="alias {{ styles[path.getRedirect] }}">{{ path.getAlias }}</td>
                        <td class="destination">{{ PATH.getByReal(path.getReal, constant('VSPath::NON_REDIRECT')).getAlias }}</td>
                        <td><input name="view" value="{{ path.getId }}" type="radio" class="minimal" /></td>
                        <td><input name="process[]" value="{{ path.getId }}" type="checkbox" class="chkPath minimal" /></td>
                    </tr>
                    {% endfor %}
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6" align="right">Chọn tất cả:</td>
                        <td><input id="chkAllPaths" type="checkbox" class="minimal" /></td>
                    </tr>
                    <tr>
                        <td colspan="6" align="right">Sửa tất cả liên kết trong nội dung:</td>
                        <td><input name="replace" type="checkbox" class="minimal" /></td>
                    </tr>
                    <tr>
                        <td colspan="7">
                            <p class="help-block"><i class="fa fa-exclamation-circle text-yellow"></i> Vui lòng cân nhắc kỹ trước khi thực hiện giải pháp trên để tránh lỗi chuyển hướng không như ý muốn hoặc chuyển hướng vòng tròn. Chỉ chọn <b>Xử lý</b> những đường dẫn mà bạn muốn cập nhật lại.</p>
                            <p class="help-block">- <b class="text-blue">Alias:</b> Đường dẫn ảo được thiết lập. </p>
                            <p class="help-block">- <b class="text-muted">Alias:</b> Đường dẫn bị chuyển hướng. </p>
                            <p class="help-block">- <b class="text-green">Đích:</b> Đường dẫn nguồn và alias sẽ được chuyển đến. Trường hợp <b class="text-blue">Alias</b> và <b class="text-green">Đích</b> không trùng nhau, hệ thống đang có sự chuyển hướng sai.</p>
                            <p class="help-block">- <b>Hiển thị:</b> Nội dung nguồn sẽ được chọn làm nội dung hiển thị.</p>
                            <p class="help-block">- <b>Xử lý:</b> Những nội dung được chọn để xử lý và cập nhật.</p>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <div class="box-footer">
            <div class="pull-right btn-group">
                <a href="{{ MODULE_URL }}" class="btn btn-default"><i class="fa fa-reply"></i> {% lang global_btn_back = 'Quay lại' %}</a>
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>
            </div>
        </div>
    </form>
</div>
{% endblock %}
{% block custom_js %}
<script>
$vsAdmin.initCheckAll('#frm-conflict', '#chkAllPaths', '.chkPath');
</script>
{% endblock %}
