{% extends 'layout.tpl' %}
{% block header %}
    {{ LANG.t(REQUEST.vs(0) ~ '_header', 'Quản lý chi phí') }}
{% endblock header %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/timepicker/bootstrap-timepicker.min.css">
<style type="text/css">
    #costs_stores_id{
        width: 170px;
    }
</style>
{% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="box box-info box-infomartion">
        <div class="box-body">
            <form action="{{ MODULE_URL }}search" method="post" class="pull-left form-inline">
                    <select class="form-control" id="costs_stores_id" name="costs_stores_id">
                            {% for row in listStore%}                               
                                <option value="{{ row.getId }}" {% if row.getId == idStore %} selected {% endif %}>
                                    {{ row.getName }}
                                </option>
                            {% endfor %}
                    </select>
                <div class="input-group">
                    <span class="input-group-btn">
                        <button style="width: 93px;margin-left: 10px;" type="submit" class="btn btn-default">
                           <i class="fa fa-search"></i> {% lang cost_searchs = 'Tìm' %}
                        </button>
                    </span>
                   
                    {% if search %}
                  <!--   <div class="messeage" style="background :#00a65a; width:100%; display: block; color:white;height:33px; margin-left: 30px;text-align: center;  font-size: 18px;">Đang tìm kiếm {{store.getName}} </div> -->
                    {% endif %}
                    {% for item in listLabel %}
                <input type="hidden" id='label_id' name="{{item.getName}}" value="{{item.getTitle}}">
                {% endfor %}
            </form>

        </div><!-- .box-body -->

                    <a href="{{ MODULE_URL }}index">
                       <button style="width: 71px;height: 34px;color: black;margin-left: 30px;"><i class="fa fa-arrow-left" aria-hidden="true"> {% lang cost_back = 'Back' %}</i></button>
                    </a>
    </div><!-- .box.box-info -->
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue text-light-red"></i>
            <h3 class="box-title">{% lang cost_list = 'Danh sách Chi phí' %}</h3>
            <div class="pull-right">
                <a href="{{ MODULE_URL }}create{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}" class="btn btn-info btn-add">
                    {% lang store_btn_create = "Thêm mới" %}
                </a>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <form id="form_multi_update_articles" action="{{ MODULE_URL }}MultiUpdate" method="post">
            <div class="col-md-2">
                <div id="sticker">
                    {% if SETTING.s(REQUEST.vs(0) ~ '_order_by', 'published_at') == 'order' %}
                    <button name="action_multi_change_order" class="btn btn-info btn-multi" type="submit" value="1" title="{% lang noedit global_btn_order_title = 'Cập nhật thứ tự' %}"><i class="fa fa-save"></i></button>
                    {% endif %}
                   <!--  <button name="action_multi_delete" class="btn btn-danger btn-multi" type="submit" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i></button> -->
                </div>
            </div>
            <table id="treetable" class="table dataTable table-responsive table-hover table-striped">
                <thead>
                    <tr>
                        <th>
                          
                        </th>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_id', 1) %}
                            <th>ID</th>
                        {% endif %}
                        <th>{% lang costs_title=' Tên chi phí' %}</th>
                        <th>{% lang costs_intro='Tóm tắt' %}</th>
                        <th>{%lang cost_day='Ngày'%}</th>
                        <th style="width: 80px"><!-- {% lang article_status = 'Trạng thái' %} --></th>
                        <th style="width: 40px">{% lang cost_view = 'Xem' %}</th>
                        <th style="width: 40px">{% lang cost_edit = 'Sửa' %}</th>
                        <th style="width: 40px"><!-- {% lang cost_delete = 'Xoá' %} --></th>
                    </tr>
                </thead>
                <tbody>
                {% for key, row in listLabel %}
                    <tr>
                        <td>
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
                        
                        <td id="td-{{ row.getId }}">
                          <!--   {% if row.getStatus %}
                            <a href="javascript:setStatus({{ row.getId }},'disable')" title="{% lang noedit global_btn_enable = 'Trạng thái đang bật, bấm vào đây để TẮT' %}"><i class="fa fa-2x fa-toggle-on"></i></a>
                            {% else %}
                            <a href="javascript:setStatus({{ row.getId }},'enable')" title="{% lang noedit global_btn_disable = 'Trạng thái đang tắt, bấm vào đây để BẬT' %}"><i class="fa fa-2x fa-toggle-off"></i></a>
                            {% endif %} -->
                        </td>
                           <td >
                            <a class="cost_show index-show" href="#" data-id='{{row.getId}}'><i  class="fa fa-eye"></i></a>
                        </td>
                        <td><a class="index-view" title="{% lang article_btn_edit_hint = "Sửa nội dung bài này" %}" href="{{ MODULE_URL }}edit/{{ row.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}"><img src="{{ VENDOR_THEME_URL }}update.png"
                        height="15" width="15"></a></td>
                        <td><!-- <a title="{% lang article_btn_delete_hint = "Xoá bài này" %}" data-objact="delete" data-objname="{{ row.getTitle }}" data-objid="{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a> -->
                        </td>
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
{% include 'partials/daterange.picker.tpl' %}
{% include 'File/Input/container.js.tpl' %}
{% include 'partials/setStatus.tpl' %}
{% include 'partials/editable.tpl' %}
{% include 'partials/confirm.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript">
jQuery(function ($) {
    $(document).ready(function() {
        $vsAdmin.initCheckAll('#form_multi_update_articles', '#chkAllArticles', '.chkArticle');

        $("#sticker").sticky({topSpacing: 60, zIndex: 999});

        /*$('.btn-multi').click(function(e) {
            e.preventDefault();

            var frm = $('#form_multi_update_articles');
            var url = '{{ MODULE_URL }}MultiUpdate';
            frm.attr('action',url);
            frm.submit();
        });*/

        $('.btn-search').click(function(){
            var sTitle = $('#search_title').val();
            var sAuthor = $('#search_author').val();
            var sFrom = $('#search_from').val();
            var sTo = $('#search_to').val();

            var url = '{{ MODULE_URL }}search&title='+sTitle+'&author='+sAuthor+'&from='+sFrom+'&to='+sTo;
            $(location).attr('href',url);
        });
    });
});

</script>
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
                <label style="font-size: 30px;margin-left: 160px;">Chi phí cửa hàng</label>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">Close</span></button>
            </div>
            <div class="modal-body" id='ctview'>
            </div>
        </div>
    </div>
</div>
{% endblock custom_js %}
