{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t(REQUEST.vs(0) ~ '_index_header',"Quản lý Email Thông Báo") }} {% endblock %}
{% block body %}
<div class="col-md-12">
    <form action="{{ MODULE_URL }}MultiUpdate" method="post">
    <div class="box box-info">
        <div class="box-body table-responsive no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th style="width: 20px">
                        <input id="chkAllContact" name="chkAll" class="minimal" type="checkbox">
                    </th>
                    <th>{% lang global_email = 'Email' %}</th>
                    <th>{% lang contact_status = 'Trạng thái' %}</th>
                    <th style="width: 40px">{% lang global_delete = "Xoá" %}</th>
                </tr>
                {% for row in items %}
                    <tr>
                        <td>
                            <input name="chkId[]" class="minimal chk_contact" type="checkbox" value="{{ type.getId }}">
                        </td>
                        <td>{{ row.getEmail }}</td>
                        <td id="td-{{ row.getId }}">
                            <hasperm>
                            {% if row.getStatus %}
                            <a href="javascript:setStatus({{ row.getId }},'disable')" title="{% lang noedit global_btn_active = 'Trạng thái đang bật, bấm vào đây để TẮT' %}"><i class="fa fa-2x fa-toggle-on"></i></a>
                            {% else %}
                            <a href="javascript:setStatus({{ row.getId }},'enable')" title="{% lang noedit global_btn_disable = 'Trạng thái đang tắt, bấm vào đây để BẬT' %}"><i class="fa fa-2x fa-toggle-off"></i></a>
                            {% endif %}
                            </hasperm>
                        </td>
                        <td>
                            <a data-objact="delete" data-objname="{{ row.getName }}" data-objid="{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a>
                        </td>
                    </tr>
                {% endfor %}
            </table>
        </div><!-- .box-body -->
        <div class="box-footer">
            <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_button_delete_title = "Xóa hết các mục đã chọn" %}">
                <i class="fa fa-remove"></i> {% lang global_delete = "Xóa" %}
            </button>
            {% include 'partials/paging.tpl' %}
        </div><!-- .box-footer -->
    </div><!-- .box -->
    </form>
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
{% include 'partials/setStatus.tpl' %}
<script type="text/javascript">
initCheckAll('#form_multi_update_file', '#chkAllContact', '.chk_contact');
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