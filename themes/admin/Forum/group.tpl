{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('forum_header',"Diễn đàn Nội Bộ") }} {% endblock %}
{% block body %}

<div class="col-md-12">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang forum_group_list = 'Danh sách các nhóm' %}</h3>
            <div class="pull-right">                
                <a href="{{ MODULE_URL }}creategroup{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}" class="btn btn-info">{% lang global_btn_create = "Thêm mới" %}</a>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <form id="form_multi_update_articles" action="{{ MODULE_URL }}MultiUpdateGroup" method="post">
            <table id="treetable" class="table dataTable table-responsive table-hover table-striped">
                <thead>
                    <tr>
                        <th>
                            <div id="sticker" class="input-group">
                                <input name="chkAll" id="chkAllArticles" class="minimal" type="checkbox">
                            </div>
                        </th>
                        <th>ID</th>
                        <th>{% lang forum_group_title = 'Tên nhóm' %}</th>
                        <th style="width: 200px">{% lang forum_group_create = 'Ngày tạo' %}</th>
                        <th style="width: 80px">{% lang topics_status = 'Trạng thái' %}</th>
                        <th style="width: 40px">{% lang topics_edit = 'Sửa' %}</th>
                        <th style="width: 40px">{% lang topics_delete = 'Xoá' %}</th>
                    </tr>
                </thead>
                <tbody>
                {% for key, row in groups %}
                    <tr>
                        <td>
                            <input name="chkId[]" class="minimal chkArticle" type="checkbox" value="{{ row.getId }}">
                        </td>
                        <td>{{ row.getId }}</td>
                        <td>{{ row.getTitle }}</td>                        
                        <td>
                            {{row.getCreatedAt | date('d/m/Y - h:m')}}
                        </td>
                        <td id="td-{{ row.getId }}">
                            {% if row.getStatus %}
                            <a href="javascript:setStatus({{ row.getId }},'disable')" title="{% lang noedit global_btn_enable = 'Trạng thái đang bật, bấm vào đây để TẮT' %}"><i class="fa fa-2x fa-toggle-on"></i></a>
                            {% else %}
                            <a href="javascript:setStatus({{ row.getId }},'enable')" title="{% lang noedit global_btn_disable = 'Trạng thái đang tắt, bấm vào đây để BẬT' %}"><i class="fa fa-2x fa-toggle-off"></i></a>
                            {% endif %}
                        </td>
                        <td><a title="{% lang topics_btn_edit_hint = "Sửa chủ đề này" %}" href="{{ MODULE_URL }}editGroup/{{ row.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                        <td><a title="{% lang lesson_btn_delete_hint = "Xoá chủ đề này" %}" data-objact="deleteGroup" data-objname="{{ row.getTitle }}" data-objid="{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                    </tr>
                {% endfor %}
                </tbody>
            </table>
            </form>
        </div><!-- .box-body -->
        <div class="box-footer">
            {% include 'partials/paging.tpl' %}
        </div>
    </div><!-- .box -->
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
<script type="text/javascript">
function setStatus(itemId, status, suffix) {
    blockPage();

    var url = '{{ MODULE_URL }}statusGroup/' + status;
    if(typeof suffix !== 'undefined') url += suffix;
    $.get(url,{ status: status, item_id: itemId }).done(function(data) {
        // data = JSON.parse(data);

        if (data.status == true) {
            if(status == 'disable') {
                html = '<a href="javascript:setStatus(' + itemId + ',\'enable\')" title="{{ LANG.t('global_btn_disable',"Đang ở trạng thái vô hiệu hóa, bấm vào đây để kích hoạt") }}"><i class="fa fa-2x fa-toggle-off"></i></a>';
            } else {
                html = '<a href="javascript:setStatus(' + itemId + ',\'disable\')" title="{{ LANG.t('global_btn_enable',"Đang ở trạng thái kích hoạt, bấm vào đây để vô hiệu hóa") }}"><i class="fa fa-2x fa-toggle-on"></i></a>';
            }

            notie.alert(1,data.message,3);
            $('#td-'+itemId).html(html);
        } else {
            notie.alert(3, data.message, 3);
        }
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });

    unBlockPage();
}

</script>

<script type="text/javascript">
$('#modal-confirm').on('show.bs.modal', function (event) {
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
        objurl = '{{ MODULE_URL }}' + objact + '/' + objid + '{{ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) | raw }}' + '{{ (REQUEST.vs(1) != 'index' ? '&back=' ~ REQUEST.vs()) | raw }}';
    }
    modal.find('#a-confirm').attr('href',objurl)
})
</script>
{% endblock custom_js %}

