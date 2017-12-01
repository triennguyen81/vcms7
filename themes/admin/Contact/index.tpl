{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t(REQUEST.vs(0) ~ '_index_header',"Quản lý thông tin liên Hệ") }} {% endblock %}
{% block body %}
<div class="col-md-12">
    <form id="form_multi_update_contacts" action="{{ MODULE_URL }}MultiUpdate" method="post">
    <div class="box box-info">
        <div class="box-header with-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{{ LANG.t(REQUEST.vs(0) ~ '_title_header',"Danh sách thông tin liên hệ") }}</h3>
            {% if SETTING.s(REQUEST.vs(0) ~ '_show_company_info_button', 1) %}
                <div class="pull-right btn-group">
                    {% if SETTING.s('contact_download', 0) %}
                    {% hasperm 'contact/download' %}<a href="{{ MODULE_URL }}download" class="btn btn-info"><i class="fa fa-download"></i> {% lang contact_btn_export = "Download" %}</a>{% endperm %}
                    {% endif %}
                    <a class="btn btn-primary" id="edit_info"><i class="fa fa-bank"></i> {% lang contact_btinfo = "Thông tin công ty" %}</a>
                </div>
            {% endif %}
        </div><!-- .box-header -->
        <div class="box-body table-responsive no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th style="width: 20px">
                        <input id="chkAllContact" name="chkAll" class="minimal" type="checkbox">
                    </th>
                    <th>{% lang global_name = 'Tên' %}</th>
                    <th>{% lang global_phone = 'Số điện thoại' %}</th>
                    <th>{% lang global_email = 'Email' %}</th>
                    <th>{% lang contact_status = 'Trạng thái' %}</th>
                    <th>{% lang contact_receive = 'Ngày nhận' %}</th>
                    <th>{% lang global_view = 'Xem' %}</th>
                    <th style="width: 40px">{% lang global_delete = "Xoá" %}</th>
                </tr>
                {% for item in items %}
                    <tr>
                        <td>
                            <input name="chkId[]" class="minimal chkContact" type="checkbox" value="{{ item.getId }}">
                        </td>
                        <td>{{ item.getName }}</td>
                        <td>{{ item.getPhone }}</td>
                        <td>{{ item.getEmail }}</td>
                        <td>
                           {% if item.getView == 1 %}
                                <span style="color: red">{% lang contact_receive_status = "Mới nhận" %}</span>
                           {% endif %}
                           {% if item.getView == 2 %}
                                <span style="color: blue">{% lang contact_viewed = "Đã xem" %}</span>
                           {% endif %}
                           {% if item.getView == 3 %}
                                <span style="color: green">{% lang contact_replyed = "Đã trả lời" %}</span>
                           {% endif %}
                        </td>
                        <td>
                            {{ item.getCreatedAt }}
                        </td>
                        <td>
                            <a href="{{ MODULE_URL }}view/{{ item.getId }}"><i class="fa fa-eye"></i></a>
                        </td>
                        <td>
                            <a data-url="{{ MODULE_URL }}delete/{{ item.getId }}" data-title="{{ item.getName }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a>
                        </td>
                    </tr>
                {% endfor %}
            </table>
        </div><!-- .box-body -->
        <div class="box-footer">
            <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_btn_delete_title = "Xóa hết các mục đã chọn" %}">
                <i class="fa fa-remove"></i> {% lang global_delete = "Xóa" %}
            </button>
            {% include 'partials/paging.tpl' %}
        </div><!-- .box-footer -->
    </div><!-- .box -->
    </form>
</div>
{% include 'Contact/view.tpl' %}
{% include 'Contact/form.tpl' %}
{% endblock %}
{% block custom_js %}
{% include 'partials/rte.tpl' %}
{% include 'partials/confirm.tpl' %}
<script type="text/javascript">
$vsAdmin.initCheckAll('#form_multi_update_contacts', '#chkAllContact', '.chkContact');
</script>
{% if view %}
<script type="text/javascript">
$('#frm-project').modal('show');
</script>
{% endif %}
<script type="text/javascript">
    $( "#edit_info" ).click(function() {
       $('#frm-contact').modal('show');
    });
</script>
{% endblock custom_js %}
