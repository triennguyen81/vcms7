{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('user_index_header',"User") }} {% endblock %}
{% block body %}

<div class="col-md-12">
    <form id="form_multi_update_articles" action="{{ MODULE_URL }}MultiUpdate" method="post">
        <div class="box">
            <div class="box-header with-border">
                <h3 class="box-title">{{ LANG.t('user_title',"Danh sách thành viên") }}</h3>
                <div class="box-tools pull-right">
                    <button name="action_multi_change_order" class="btn btn-info" type="submit" value="1" title="{% lang noedit global_button_order_title = 'Cập nhật thứ tự' %}"><i class="fa fa-sort" aria-hidden="true"></i></button>
                    <a class="btn btn-info" href="vsadmin.php?vs=user/add" title="{% lang user_add = 'Thêm mới' %}"><i class="fa fa-plus" aria-hidden="true"></i></a>
                    <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_button_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i></button>                 
                    <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-plus"></i></button>
                </div>
            </div>
            <div class="box-body">

                <table>
                    <tr>
                        <th style="width: 50px">
                            <div id="sticker" class="input-group">
                                <span class="input-group-addon">
                                    <input name="chkAll" id="chkAllArticles" class="minimal" type="checkbox">
                                </span>                               
                            </div>
                        </th>
                        <th style="width: 50px">{{ LANG.t('user_ID',"ID") }}</th>
                        <th style="width: 200px">{{ LANG.t('user_fullname',"Họ Tên") }}</th>
                        <th style="width: 200px">{{ LANG.t('user_email',"Email") }}</th>            
                        <th style="width: 150px">{{ LANG.t('user_dayjoin',"Ngày gia nhập") }}</th>
                        <th style="width: 120px">{{ LANG.t('user_oder',"Thứ tự") }}</th>
                        <th style="width: 100px">{{ LANG.t('user_status',"Trạng thái") }}</th>                          
                        <th style="width: 80px">{{ LANG.t('user_edit',"Sửa") }}</th>
                        <th style="width: 50px">{{ LANG.t('user_remove',"Xóa") }}</th>
                    </tr>
                    {% for item in items%}
                    <tr>
                        <td style="text-align: center">                            
                            <input name="chkId[]" class="minimal chkArticle" type="checkbox" value="{{ item.getId }}">                            
                        </td>
                        <td>
                            {{ item.getId }}
                        </td>
                        <td>
                            {{ item.getName }}
                        </td>
                        <td>
                            {{ item.getEmail }}
                        </td>                       
                        <td>
                            {{ item.getCreatedAt }}
                        </td>
                       <td>
                            <hasperm>
                            <input name="chkOrder[]" style="width:70px" type="text" class="form-control" value="{{ item.getOrder }}" />
                            <input name="hdId[]" type="hidden" class="form-control" value="{{ item.getId }}" />
                            </hasperm>
                        </td>
                        <td id="td-{{ item.getId }}">
                            <hasperm>
                            {% if item.getStatus %}
                            <a href="javascript:setStatus({{ item.getId }},'disable')" title="{% lang noedit global_btn_active = 'Trạng thái đang bật, bấm vào đây để TẮT' %}"><i class="fa fa-2x fa-toggle-on"></i></a>
                            {% else %}
                            <a href="javascript:setStatus({{ item.getId }},'enable')" title="{% lang noedit global_btn_disable = 'Trạng thái đang tắt, bấm vào đây để BẬT' %}"><i class="fa fa-2x fa-toggle-off"></i></a>
                            {% endif %}
                            </hasperm>
                        </td>
                        <td>
                            <hasperm>
                            <a href="{{ MODULE_URL }}edit/{{ item.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a>
                            </hasperm>
                        </td>                        
                        <td>
                            <hasperm>
                                <a data-objact="delete" data-objname="{{ item.getTitle }}" data-objid="{{ item.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a>
                            </hasperm>
                        </td>
                    </tr>
                    {% endfor %}
                </table>
            </div>
            <div class="box-footer">
                <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_button_delete_title = "Xóa hết các mục đã chọn" %}">
                    <i class="fa fa-remove"></i> {% lang global_delete = "Xóa" %}
                </button>
                {% include 'partials/paging.tpl' %}
            </div><!-- .box-footer -->
        </div>
    </form>
</div>

{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
{% include 'partials/setStatus.tpl' %}
{% include 'partials/editable.tpl' %}
{% endblock custom_js %}
