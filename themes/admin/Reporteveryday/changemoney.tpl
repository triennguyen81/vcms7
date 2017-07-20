{% extends 'layout.tpl' %}
{% block custom_css %}
<style type="text/css">

</style>
{% endblock custom_css %}
{% block header %}{% lang changemoneys_header = 'Quản lý tiền tệ' %}{% endblock %}
{% block body %}
<div class="col-md-12">
    <!-- Default box -->
    {% if edit %}
        <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}editchangemoney" method="post" enctype="multipart/form-data">
        <input type="hidden" name="changemoney_id" value="{{data.getId}}">
    <div class="box">
        <div class="box-header with-border">
            <i class="fa fa-plus-circle  text-light-red"></i>
            <h3 class="box-title">
                {% lang changemoney_create_title = 'Đổi tiền xu' %}
            </h3>
            <div id="sticker" class="pull-right">
                <div class="pull-right btn-group">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</button>
                    <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL ~ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) }}'"><i class="fa fa-reply"></i> {% lang global_cancel = 'Bỏ qua' %}</button>
                </div>
            </div>
        </div><!-- .box-header -->
        <div class="box-body">
            <div class="form-group col-md-6">
                <label for="title">{% lang changemoney_name = 'Tiêu đề' %}
                <small class="label bg-red">{% lang changemoney_required = 'Bắt buộc' %}</small></label>
                <input type="text" class="form-control inputSlug" id="changemoney_name" name="changemoney_name" placeholder="{% lang noedit changemomey_name = "Nhập vào tiêu đề" %}" value="{{ data.getName }}">
                <p class="help-block">{% lang changemoneys_title_help = "Tiêu đề hiển thị trên trang nội dung" %}.</p>

            </div>
            <div class="form-group col-md-6">
                <label for="title">{% lang changemoney_store = 'Cửa hàng' %}</label>
                 <select class="form-control" id="changemoney_store_id" name="changemoney_store_id">
                    {% for key, row in listStore %}
                    <option value="{{ row.getId }}">{{ row.getName}}</option>
                    {% endfor %}
                </select>
                 <p class="help-block">{% lang changemoney_store_help = "Tên cửa hàng hiển thị trên trang nội dung" %}.</p>

            </div>
                <div class=" form-group col-md-4">
                    <label for="title">{% lang changemoney_firstday = 'Số tiền nhận' %}
                    <small class="label bg-red">{% lang changemoney_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class=" form-control  " id="changemoney_papers" name="changemoney_firstday" placeholder="{% lang changemomey_firstdays  = "Nhập vào giá trị tiền nhận" %}" value="{{data.getFirstday}}">
                    <p class="help-block">{% lang changemoney_firstday_help = "Tiền nhận đầu ngày hiển thị trên trang nội dung" %}.</p>
                </div>
                 <div class=" form-group col-md-4">
                    <label for="title">{% lang changemoney_papermoney = 'Tiền mặt' %}
                    <small class="label bg-red">{% lang changemoney_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class=" form-control" id="changemoney_papers" name="changemoney_papers" placeholder="{% lang noedit changemomey_paper = "Nhập vào giá trị tiền mặt" %}" value="{{data.getPapers}}">
                     <p class="help-block">{% lang changemoney_paper_help = "Tiền mặt hiển thị trên trang nội dung" %}.</p>
                </div>
                 <div class=" form-group col-md-4">
                       <label for="title">{% lang changemoney_papercoin = 'Tiền xu' %}
                    <small class="label bg-red">{% lang changemoney_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class="  form-control" id="changemoney_coins" name="changemoney_coins" placeholder="{% lang noedit changemomey_coins = "Nhập vào giá trị tiền xu" %}" value="{{ data.getCoins }}">
                    <p class="help-block">{% lang changemoney_coins_help = "Tiền xu hiển thị trên trang nội dung" %}.</p>
                </div>


        </div><!-- .box-body -->
    </div>
    </form>
    {% else %}
    <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}changemoney" method="post" enctype="multipart/form-data">
    <div class="box">
        <div class="box-header with-border">
            <i class="fa fa-plus-circle text-light-blue text-light-red"></i>
            <h3 class="box-title">
                {% lang changemoney_create_title = 'Đổi tiền xu' %}
            </h3>
            <div id="sticker" class="pull-right">
                <div class="pull-right btn-group">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</button>
                    <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL ~ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) }}'"><i class="fa fa-reply"></i> {% lang global_cancel = 'Bỏ qua' %}</button>
                </div>
            </div>
        </div><!-- .box-header -->
        <div class="box-body">
            <div class="form-group col-md-6">
                <label for="title">{% lang changemoney_name = 'Tiêu đề' %}
                <small class="label bg-red">{% lang changemoney_required = 'Bắt buộc' %}</small></label>
                <input type="text" class="form-control inputSlug" id="changemoney_name" name="changemoney_name" placeholder="{% lang noedit changemomey_name = "Nhập vào tiêu đề" %}" value="{{ data.getName }}">
                <p class="help-block">{% lang changemoney_title_help = "Tiêu đề hiển thị trên trang nội dung" %}.</p>

            </div>
            <div class="form-group col-md-6">
                <label for="title">{% lang changemoney_store = 'Cửa hàng' %}</label>
                 <select class="form-control" id="changemoney_store_id" name="changemoney_store_id">
                    {% for key, row in listStore %}
                    <option value="{{ row.getId }}">{{ row.getName}}</option>
                    {% endfor %}
                </select>
                   <p class="help-block">{% lang changemoney_store_help = "Tên cửa hàng hiển thị trên trang nội dung" %}.</p>


            </div>
                <div class=" form-group col-md-4">
                     <label for="title">{% lang changemoney_firstday = 'Số tiền nhận' %}
                    <small class="label bg-red">{% lang changemoney_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class=" form-control vsnumber " id="changemoney_papers" name="changemoney_firstday" placeholder="{% lang changemomey_firstdays  = "Nhập vào giá trị tiền nhận" %}" value="{{data.getFirstday}}">
                    <p class="help-block">{% lang changemoney_firstday_help = "Tiền nhận đầu ngày hiển thị trên trang nội dung" %}.</p>
                </div>
                <div class=" form-group col-md-4">
                     <label for="title">{% lang changemoney_papermoney = 'Tiền mặt' %}
                    <small class="label bg-red">{% lang changemoney_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class=" form-control vsnumber " id="changemoney_papers" name="changemoney_papers" placeholder="{% lang changemomey_paper = "Nhập vào giá trị tien mặt" %}" value="{{data.getPapers}}">
                    <p class="help-block">{% lang changemoney_paper_help = "Tiền mặt hiển thị trên trang nội dung" %}.</p>
                </div>
                  <div class=" form-group col-md-4">
                     <label for="title">{% lang changemoney_papercoin = 'Tiền xu' %}
                    <small class="label bg-red">{% lang changemoney_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class=" form-control vsnumber " id="changemoney_coins" name="changemoney_coins" placeholder="{% lang changemomey_coinss = "Nhập vào giá trị tiền xu" %}" value="{{ data.getCoins }}">
                    <p class="help-block">{% lang changemoney_coins_help = "Tiền xu hiển thị trên trang nội dung" %}.</p>
                </div>
            <div class="form-group">
                <table id="treetable" class="table dataTable table-responsive table-hover table-striped">
                <thead>
                    <tr>
                        <th>

                        </th>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_id', 1) %}
                            <th>ID</th>
                        {% endif %}
                        <th>{% lang changemoney_name='Tiêu đề' %}</th>
                        <th>{% lang changemoney_stores='Cửa hàng' %}</th>
                        <th>{% lang changemoney_paper='Tiền nhận' %}</th>
                        <th>{% lang changemoney_paper='Tiền mặt' %}</th>
                        <th>{% lang changemoney_coins='Tiền xu' %}</th>
                        <th>{%lang changemoney_day='Ngày'%}</th>
                        <th style="width: 40px">{% lang cost_edit = 'Sửa' %}</th>
                        <th style="width: 40px">{% lang cost_delete = 'Xoá' %}</th>
                    </tr>
                </thead>
                <tbody>
                {% for key, row in listChangemoney %}
                    <tr>
                        <td>
                        </td>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_id', 1) %}
                            <td>{{ row.getId }}</td>
                        {% endif %}
                         <td>

                                {{row.getName}}
                        </td>
                        <td>
                        {% for item in listStore %}
                            {% if item.getId== row.getStoreId %}
                                    {{item.getName}}
                            {% endif %}
                        {% endfor %}
                        </td>
                        <td class="">
                            {{row.getFirstday|number_format('2','.',',')}}
                        </td>
                         <td class="">
                            {{row.getPapers|number_format('2','.',',')}}
                        </td>
                         <td class="">
                            {{row.getCoins|number_format('2','.',',')}}
                        </td>

                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_publish_datetime', 1) %}
                            <td>{{ row.getCreatedAt|date('d/m/Y')}}</td>
                        {% endif %}
                        <td><a title="{% lang article_btn_edit_hint = "Sửa nội dung bài này" %}" href="{{ MODULE_URL }}editchangemoney/{{ row.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}"><img src="{{ VENDOR_THEME_URL }}update.png" height="20" width="20"></a></td>
                        <td><a title="{% lang article_btn_delete_hint = "Xoá bài này" %}" data-objact="delete" class="delete_changemoney" data-objname="{{row.getName}}" data-objid="{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><img src="{{ VENDOR_THEME_URL }}delete.png" height="15" width="15"></a></td>
                    </tr>
                {% endfor %}
                </tbody>
            </table>
            </div>
        </div><!-- .box-body -->

    </div>
    </form>
    <!-- /.box -->
    {% endif %}
</div>

{% endblock body %}
{% block custom_js %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}autonumeric/autoNumeric-min.js"></script>
<script type="text/javascript">

$('#frm').submit(function(){
        $('.vsnumber').each(function(){
            $(this).val($(this).autoNumeric('get'));
        });
    });


$('.vsnumber').autoNumeric('init');
$(document).ready(function(){
        $('.delete_changemoney').click(function(e){
            if (confirm("{% lang changemoney_delete_question = 'Bạn có muốn xóa đối tượng này ko???' %}") == true) {
                var changemoney_id = $(this).attr('data-objid');
                var url = '{{ MODULE_URL }}deleteChangemoney';
                $.get(url, {id:changemoney_id})
                location.reload();
            }
        });
    });
</script>
{% endblock custom_js %}
