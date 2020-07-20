{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t(REQUEST.vs(0) ~ '_index_header',"Quản lý thông tin liên Hệ") }} {% endblock %}
{% block body %}
<div class="col-md-12">
	<form id="form_multi_update_contacts" action="{{ MODULE_URL }}MultiUpdate" method="post">
    <div class="box box-info">
        <div class="box-header with-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{{ LANG.t(REQUEST.vs(0) ~ '_title_header',"Danh sách thông tin liên hệ") }}</h3>
            <div class="box-body">
            	<div class="btn-group">
              	<button type="button" class="btn btn-success" id="inbox">
                Inbox
              	</button>
              	<button type="button" class="btn btn-success"id="spambox">
                Spambox
              	</button>
              	</div>
            </div>
        </div><!-- .box-header -->
        <div class="box-body table-responsive">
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
                    <th>{% lang global_action = 'Tác vụ' %}</th>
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
                                <span style="color: red">{% lang contact_receive_status = 'Mới nhận' %}</span>
                           {% endif %}
                           {% if item.getView == 2 %}
                                <span style="color: blue">{% lang contact_viewed = 'Đã xem' %}</span>
                           {% endif %}
                           {% if item.getView == 3 %}
                                <span style="color: green">{% lang contact_replyed = 'Đã trả lời' %}</span>
                           {% endif %}
                        </td>
                        <td>
                            {{ item.getCreatedAt }}
                        </td>
                        <td class="btn-group">
                        	{% if item.getIsSpam == 1 %}
                            	<a class="btn btn-default" href="{{ MODULE_URL }}viewspam/{{ item.getId }}"><i class="fa fa-eye"></i></a>
                        	{% else %}
                        		<a class="btn btn-default" href="{{ MODULE_URL }}view/{{ item.getId }}"><i class="fa fa-eye"></i></a>
                        	{% endif %}
                            {% if item.getIsSpam == 1 %}
                                <a class="btn btn-default" href="{{ MODULE_URL }}unspam/{{ item.getId }}"><i class="fa fa-filter"></i> Bỏ Spam</a>
                            {% else %}
                                <a class="btn btn-default" href="{{ MODULE_URL }}reportspam/{{ item.getId }}" title="Báo spam"><i class="fa fa-warning"></i></a>
                            {% endif %}
                            <a class="btn btn-danger" data-url="{{ MODULE_URL }}delete/{{ item.getId }}" data-title="{{ item.getName }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="fa fa-close"></i></a>
                        </td>
                    </tr>
                {% endfor %}
            </table>
        </div><!-- .box-body -->
        <div class="box-footer">
            <div class="btn-group">
                <button data-action="{{ MODULE_URL }}builkspam" title="Mark as spam" class="btn-action btn btn-default"><i class="fa fa-warning"></i></button>
                <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}">
                    <i class="fa fa-remove"></i> {% lang global_delete = 'Xóa' %}
                </button>
            </div>
            {% include 'partials/paging.tpl' %}
        </div><!-- .box-footer -->
    </div><!-- .box -->
    </form>
</div>
{% include 'Contact/view.tpl' %}
{% include 'Contact/form.tpl' %}
{% endblock %}
{% block custom_js %}

{% include 'partials/modal.confirm.tpl' %}
<script>
$vsAdmin.initCheckAll('#form_multi_update_contacts', '#chkAllContact', '.chkContact');
</script>
{% if view %}
<script>
$('#frm-project').modal('show');
</script>
{% endif %}
<script>
    $('.btn-action').click(function($e) {
        $e.preventDefault();
        $('#form_multi_update_contacts').attr('action',$(this).data('action')).submit();

    });

    $( "#edit_info" ).click(function() {
       $('#frm-contact').modal('show');
    });
    $( "#inbox" ).click(function() {
    	//alert(" {{ MODULE_URL }}index#spambox ");
       window.location.href = " {{ MODULE_URL }}index ";
    });
    $( "#spambox" ).click(function() {
    	//alert(" {{ MODULE_URL }}index#spambox ");
       window.location.href = " {{ MODULE_URL }}spambox ";
    });
</script>
{% endblock custom_js %}
