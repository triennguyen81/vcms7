{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datatables/dataTables.bootstrap.css">
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/select2/select2-bootstrap.css">
<style type="text/css">
.assign-td {
    position: relative;
}
.assign-container {
    position: absolute;
    display: none;
    bottom: 10px;
    right: 10px;
    background: #fff;
    border: 1px solid #ddd;
    padding: 10px 15px;
    width: 300px;
    box-shadow: 5px 5px 5px #888;
}
.select2-hidden-accessible { position: absolute !important;}
.select2-container {width: 100% !important;}
</style>
{% endblock %}
{% block header %}{% lang content_requestlist_header = "Danh sách yêu cầu bài viết" %} {% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang content_requestlist = "Danh sách yêu cầu" %}</h3>
            <div class="pull-right">
                <a href="{{ MODULE_URL }}request" class="btn btn-default"><i class="fa fa-plus"></i></a>
            </div>
        </div>
        <div class="box-body table-responsive no-padding">
            <div class="col-md-12">
                <div class="col-md-6">
                    <div class="row dataTables_length">
                        <label>{% lang content_request_view = "Xem yêu cầu" %}:
                            <select style="width: 110px" id="request-view" class="form-control">
                                {% hasperm 'nolock' 'content/request/all' %}<option value="all"{% if viewtype == 'all' %} selected{% endif %}>{% lang noedit content_request_viewall = "Tất cả" %}</option>{% endperm %}
                                {% hasperm 'nolock' 'content/request/selfpost' %}<option value="self"{% if viewtype == 'self' %} selected{% endif %}>{% lang noedit content_request_viewself = "Của bạn" %}</option>{% endperm %}
                                {% hasperm 'nolock' 'content/request/assigned' %}<option value="assign"{% if viewtype == 'assign' %} selected{% endif %}>{% lang noedit content_request_viewassign = "Được phân bổ" %}</option>{% endperm %}
                            </select>
                        </label>
                    </div>
                </div>
                {% include 'partials/paging.tpl' %}
            </div>
            <table class="table table-responsive table-hover table-striped">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>{% lang content_request_type = "Loại" %}</th>
                    <th>{% lang content_request_title = "Tiêu đề" %}</th>
                    <th>{% lang content_request_user = "Người yêu cầu" %}</th>
                    <th>{% lang content_request_project = "Dự án" %}</th>
                    <th>{% lang content_request_assign = "Người viết" %}</th>
                    <th style="width: 90px">{% lang content_request_time = "Thời gian" %}</th>
                    <th>{% lang content_request_status = "Tình trạng" %}</th>
                    <th style="width: 40px">{% lang project_cancel_action = "Huỷ" %}</th>
                </tr>
                </thead>
                <tbody>
                {% for row in list %}
                <tr>
                    <td>{{ row.getId }}</td>
                    <td><span title="{{ row.getGrade.getIntro }}">
                        <a data-toggle="modal" data-target="#modal-ajax" href="#" data-url="{{ MODULE_URL }}requestdetail&requestId={{ row.getId }}">{{ row.getGrade.getTitle }}</a>
                    </span></td>
                    <td>{% if row.getTitle %}{{ row.getTitle }}
                        {% else %}{% lang content_request_no_title = "Không yêu cầu" %}{% endif %}</td>
                    <td>{{ row.getUser.getFirstName }}</td>
                    <td>{{ row.getProject.getName }}</td>
                    <td class="assign-td">{% if row.getAssignId %}
                            <a id="assign-name-{{ row.getId }}" data-id="{{ row.getId }}" class="assign" title="{% lang noedit content_assigned = "Click chọn phân công cho người khác" %}" href="javascript:void(0);">{{ row.getAssign.getFirstName }}</a>
                        {% else %}
                        <a id="assign-name-{{ row.getId }}" data-id="{{ row.getId }}" class="assign" title="{% lang noedit content_not_assigned = "Chưa phân công" %}" href="javascript:void(0);"><i class="text-red frown fa-2x fa fa-frown-o"></i></a>
                        {% endif %}
                        {% if row.isActive or row.isAssigned %}
                        {% hasperm 'nolock' 'content/request/assign' %}
                        <div id="assign-{{ row.getId }}" class="form-group assign-container">
                            <div class="input-group">
                                <select id="assign-select-{{ row.getId }}" class="form-control select2">
                                    {% for writer in writers %}
                                    <option value="{{ writer.getId }}">{{ writer.getFirstName }} {{ writer.getLastName }}</option>
                                    {% endfor %}
                                </select>
                                <span class="input-group-btn">
                                    <button data-id="{{ row.getId }}" class="btn-assign btn btn-primary" type="button">Phân bổ</button>
                                </span>
                            </div>
                        </div>
                        {% endperm %}
                        {% else %}
                        <div id="assign-{{ row.getId }}" class="form-group assign-container">
                            {% lang content_request_writing_lock = "Bài viết đang được viết, không thể phân công cho người khác "%}
                        </div>
                        {% endif %}
                    </td>
                    <td>{{ row.getTime }}</td>
                    <td id="status-td-{{ row.getId }}">{% if row.isWritten %}<a title="{% lang noedit content_written = "Đã viết" %}" href="javascript:void(0);"><i class="text-green smile fa-2x fa fa-smile-o"></i></a>
                        {% elseif row.isWriting %}<a class="writing" title="{% lang noedit content_request_writing = "Đang viết" %}" {% if row.isWriter %}href="{{ MODULE_URL }}submit&requestId={{ row.getId }}"{% else %}href="javascript:void(0);"{% endif %}><i class="text-light-blue fa-2x fa fa-pencil"></i></a>
                        {% else %}<a{% if row.getAssignId == ADMIN.getId %} class="dowriting"{% endif %} data-assignid="{{ row.getAssignId }}" data-id="{{ row.getId }}" title="{% lang noedit content_not_write = "Chưa viết" %}" href="javascript:void(0);"><i class="text-red fa-2x fa frown fa-frown-o"></i></a>{% endif %}</td>
                    <td>{% if row.cancelable %}<a title="{% lang noedit content_requests_cancel_title = "Huỷ yêu cầu này" %}" data-objact="cancelrequest" data-objname="{{ row.getName }}" data-objid="{{ row.getId }}" data-toggle="modal" data-target="#modal-cancel" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a>
                        {% endif %}
                    </td>
                </tr>
                {% endfor %}
                </tbody>
            </table>
        </div><!-- .box-body -->
        <div class="box-footer">
            {% include 'partials/paging.tpl' %}
        </div>
    </div><!-- .box-info -->
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/ajax.model.tpl' %}
<div id="modal-cancel" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">{% lang content_request_cancel = "Xác nhận huỷ yêu cầu" %}: <b id="h4-name"></b></h4>
      </div>
      <div class="modal-body">
        <p>{% lang content_request_cancel_confirm_msg = "Bạn có chắc muốn huỷ yêu cầu này" %}?</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">{% lang global_confirm_no = "Không" %}</button>
        <a id="a-confirm" href="" role="button" class="btn btn-primary">{% lang global_confirm_yes = "Có" %}</a>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<script type="text/javascript">
$('.frown').hover(function() {
    $(this).removeClass('fa-frown-o text-red');
    $(this).addClass('fa-smile-o text-green');
});
$('.frown').mouseout(function() {
    $(this).removeClass('fa-smile-o text-green');
    $(this).addClass('fa-frown-o text-red');
});

$('#request-view').on('change', function () {
    var url = '{{ MODULE_URL }}view&type=' + $(this).val();
    $(location).attr('href', url);
});
$('#modal-cancel').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget) // Button that triggered the modal
    var objid = button.data('objid') // Extract info from data-* attributes
    var objname = button.data('objname')
    var objact = button.data('objact')
    var objurl = button.data('objurl')
    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
    var modal = $(this)
    modal.find('#h4-name').text(objname)
    if(objurl == undefined){
        objurl = '{{ MODULE_URL }}' + objact + '/' + objid;
    }
    modal.find('#a-confirm').attr('href',objurl)
})
// Action for leader assign to a persion
{% hasperm 'nolock' 'content/request/assign' %}
$('.assign').click(function() {
    var id = $(this).data('id');
    $('#assign-'+id).toggle('slow');
});
{% endperm %}
// Action for person who assigned to change status to writing
{% hasperm 'content/assignable' %}
$('.dowriting').click(function() {
    var id = $(this).data('id');
    var assignId = $(this).data('assignid');
    var url = "{{ MODULE_URL }}writing";
    $.post(url,{ requestId: id, assignId: assignId })
    .done(function(data) {
        $('#status-td-'+id).html(data);
    })
    .fail(function(jqXHR, textStatus) {
        notie.alert(3, "Request failed: " + textStatus, 3);
    });
});
{% endperm %}
$(document).mouseup(function (e)
{
    var container = $(".assign-container");

    if (!container.is(e.target) // if the target of the click isn't the container...
        && container.has(e.target).length === 0) // ... nor a descendant of the container
    {
        container.hide();
    }
});
$('.btn-assign').click(function() {
    var id = $(this).data('id');
    var assignId = $('#assign-select-'+id).val();
    var url = "{{ MODULE_URL }}assign";
    $.post(url,{ requestId: id, assignId: assignId })
    .done(function(data) {
        $('#assign-name-'+id).html(data);
        $('#assign-'+id).toggle('slow');
    })
    .fail(function(jqXHR,textStatus) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});
</script>
{% endblock %}
