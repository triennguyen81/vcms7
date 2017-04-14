{% extends 'layout.tpl' %}
{% block custom_css %}
<style type="text/css">
.tooltip-inner {
    max-width: 300px;
    /* If max-width does not work, try using width instead */
    width: 240px; 
    text-align: left;
    padding-left: 15px;
    background-color: #73AD21;
    font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
    font-style: normal;
    font-weight: normal;
    color: #FFFFFF; 
    font-size: 16px;
    border: 1px solid green;
    filter: alpha(opacity=0.8);
    opacity: 0.8;
}

</style>
{% endblock %}

{% block header %}
    {{ LANG.t(REQUEST.vs(0) ~ '_header', 'Quản lý cửa hàng') }}
{% endblock header %}
{% block body %}
<div class="col-md-12">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue text-light-red"></i>
            <h3 class="box-title">{% lang store_list = 'Danh sách Cửa hàng' %}</h3>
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
                    <!-- <button name="action_multi_delete" class="btn btn-danger btn-multi" type="submit" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i></button> -->
                </div>
            </div>
            <table id="treetable" class="table dataTable table-responsive table-hover table-striped">
                <thead>
                    <tr>
                        <!-- <th>
                            <div id="sticker" class="input-group">
                                <input name="chkAll" id="chkAllArticles" class="minimal" type="checkbox">
                            </div>
                        </th> -->
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_id', 1) %}
                            <th style="width: 50px">ID</th>
                        {% endif %}
                        <th style="width: 500px">{% lang store_name='Tên cửa hàng' %}</th>
                        <th style="width: 400px">{% lang store_employees
='Nhân viên' %}</th>
                  <!--       {% if SETTING.s(REQUEST.vs(0) ~ '_show_image', 1) %}
                            <th style="width: 80px">{% lang store_picture = 'Hình' %}</th>
                        {% endif %} -->
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_publish_datetime', 1) %}
                            <th>
                                <a title="{% lang store_sort = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}index&sort=created_at{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                                    {% lang s_createat = 'Ngày tạo' %}
                                </a>
                            </th>
                        {% endif %}
                        <!-- <th style="width: 100px">{% lang article_status = 'Trạng thái' %}</th> -->
                        <th style="width: 80px">{% lang store_edit = 'Sửa' %}</th>
                        <th style="width: 80px">{% lang store_delete = 'Xoá' %}</th>
                    </tr>
                </thead>
                <tbody>
                {% for key, row in list %}
                    <tr>
                        <!-- <td>
                            <input name="chkId[]" class="minimal chkArticle" type="checkbox" value="{{ row.getId }}">
                        </td> -->
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_id', 1) %}
                            <td>{{ row.getId }}</td>
                        {% endif %}
                        <td>{{ row.getName }}</td>
                        <td>
                            <div>
                                 <ul class="list-inline">
                                 {% set infoManager = '' %}
                                {% for key, value in user[row.getId]['manager'] %}
                                    {% set infoManager = infoManager ~ value.getFirstName  ~ ' ' ~  value.getLastName  ~ '<br>' %}
                                {% endfor %}
                                    <li><a href="#" data-toggle="tooltip" data-placement="top" data-html="true" title="{{infoManager}}"> Manager </a></li>
                                {% set infoCashier = '' %}
                                {% for key, value in user[row.getId]['cashier'] %}
                                    {% set infoCashier = infoCashier ~ value.getFirstName  ~ ' ' ~  value.getLastName  ~ '<br>' %}
                                {% endfor %}    
                                    <li><a href="#" data-toggle="tooltip" data-placement="top" data-html="true" title="{{infoCashier}}"> Cashier </a></li>
                                {% set infoStaff = '' %}
                                {% for key, value in user[row.getId]['staff'] %}
                                    {% set infoStaff = infoStaff ~ value.getFirstName  ~ ' ' ~  value.getLastName  ~ '<br>' %}
                                {% endfor %}
                                    <li><a href="#" data-toggle="tooltip" data-placement="top" data-html="true" title="{{infoStaff}}"> Staff </a></li>
                                </ul>
                            </div> 
                        </td>
                       <!--  {% if SETTING.s(REQUEST.vs(0) ~ '_show_image', 1) %}
                            <td>
                                {% if listFiles[key].getImageUrl %}
                                    <a href="{{ listFiles[key].getImageUrl }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ listFiles[key].getFileName }}" title="{% lang file_view_image = 'Xem hình đầy đủ' %}">
                                        <img src="{{ listFiles[key].getImageThumbUrl(100, 90) }}" alt="{{ listFiles[key].getName }}" />
                                    </a>
                                {% endif %}
                            </td>
                        {% endif %} -->
                      
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_publish_datetime', 1) %}
                            <td style="width:300px">{{ row.getCreatedAt|date('d/m/Y') }}</td>
                        {% endif %}
                        
                     <!--    <td id="td-{{ row.getId }}">
                            {% if row.getStatus %}
                            <a href="javascript:setStatus({{ row.getId }},'disable')" title="{% lang noedit global_btn_enable = 'Trạng thái đang bật, bấm vào đây để TẮT' %}"><i class="fa fa-2x fa-toggle-on"></i></a>
                            {% else %}
                            <a href="javascript:setStatus({{ row.getId }},'enable')" title="{% lang noedit global_btn_disable = 'Trạng thái đang tắt, bấm vào đây để BẬT' %}"><i class="fa fa-2x fa-toggle-off"></i></a>
                            {% endif %}
                        </td> -->

                        <td><a title="{% lang article_btn_edit_hint = "Sửa nội dung bài này" %}" href="{{ MODULE_URL }}edit/{{ row.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}"> <img src="{{ VENDOR_THEME_URL }}update.png" height="15" width="15"></a></td>
                        <td><a title="{% lang article_btn_delete_hint = "Xoá bài này" %}" data-objact="removeStore" data-objname="{{ row.getName }}" data-objid="{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"> <img src="{{ VENDOR_THEME_URL }}delete.png" height="15" width="15"></a></td>
                    </tr>
                {% endfor %}
                </tbody>
            </table>
            </form>
        </div><!-- .box-body -->
    </div><!-- .box -->
    </div>
{% endblock %}
{% block custom_js %}
{% include 'partials/filer.tpl' %}
{% include 'store/confirm_delete.tpl' %}
{% endblock custom_js %}
