{% extends 'layout.tpl' %}
{% block header %}
    {{ LANG.t(REQUEST.vs(0) ~ '_header', 'Quản lý chi phí') }}
{% endblock header %}
{% block body %}
<div class="col-md-12">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang cost_list = 'Danh sách Chi phí' %}</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <form id="form_multi_update_articles" action="{{ MODULE_URL }}MultiUpdate" method="post">
            <div class="col-md-2">
                <div id="sticker">
                    {% if SETTING.s(REQUEST.vs(0) ~ '_order_by', 'published_at') == 'order' %}
                    <button name="action_multi_change_order" class="btn btn-info btn-multi" type="submit" value="1" title="{% lang noedit global_btn_order_title = 'Cập nhật thứ tự' %}"><i class="fa fa-save"></i></button>
                    {% endif %}
                    <button name="action_multi_delete" class="btn btn-danger btn-multi" type="submit" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i></button>
                </div>
            </div>
            <table id="treetable" class="table dataTable table-responsive table-hover table-striped">
                <thead>
                    <tr>
                        <th>
                            <div id="sticker" class="input-group">
                                <input name="chkAll" id="chkAllArticles" class="minimal" type="checkbox">
                            </div>
                        </th>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_id', 1) %}
                            <th>ID</th>
                        {% endif %}
                        <th>{% lang labels_title='Tên báo cáo' %}</th>
                        <th>{% lang labels_intro='Tóm tắt' %}</th>
                        <th>{%lang cost_day='Ngày'%}</th>
                         <th style="width: 40px">{% lang cost_view = 'Xem' %}</th>
                        <th style="width: 40px">{% lang cost_edit = 'Sửa' %}</th>
                        <th style="width: 40px"><!-- {% lang cost_delete = 'Xoá' %} --></th>
                    </tr>
                </thead>
                <tbody>
                {% for row in searchStore %}
                    <tr>
                        <td>
                            <input name="chkId[]" class="minimal chkArticle" type="checkbox" value="{{ row.getId }}">
                        </td>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_id', 1) %}
                            <td>{{ row.getId }}</td>
                        {% endif %}
                         <td>
                            {{row.getTitle}}
                        </td>
                        <td>
                            {{row.getIntro}}
                        </td>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_publish_datetime', 1) %}
                            <td>{{ row.getCreatedAt|date('d/m/Y')}}</td>
                        {% endif %}
                        <td >
                            <a class="cost_show" href="#" data-id='{{row.getId}}'><i  class="fa fa-eye"></i></a>
                        </td>
                        <td><a title="{% lang article_btn_edit_hint = "Sửa nội dung bài này" %}" href="{{ MODULE_URL }}edit/{{ row.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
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

<script type="text/javascript">

$(document).ready(function(){
    $(".cost_show").click(function(){

        cost_id=$(this).attr('data-id');

        var url = '{{ MODULE_URL }}view/'+cost_id;
        $.post(url, {id_cost:cost_id})
        .done(function(data){
            $('#ctview').html(data);
            $("#form-view").modal();
        })
        .fail(function( jqXHR, textStatus ) {console.log('fail');
            $("#form-view").modal();
        });
    });
});
</script>

<div id="form-view" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body" id='ctview'>

            </div>
        </div>
    </div>
</div>
{% include 'partials/daterange.picker.tpl' %}
{% include 'File/Input/container.js.tpl' %}
{% include 'partials/setStatus.tpl' %}
{% include 'partials/editable.tpl' %}
{% include 'partials/confirm.tpl' %}
{% endblock custom_js %}
