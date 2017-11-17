<div class="box box-info">
    <div class="box-header width-border">
        <i class="fa fa-bars text-light-blue"></i>
        <h3 class="box-title">{% lang credential_list = "Danh sách thông tin đăng nhập" %}</h3>
        <div class="col-md-6 box-tools pull-right">
            <form method="post" action="{{ MODULE_URL }}search">
                <div class="input-group row">
                    <input name="keyword" class="form-control" placeholder="{% lang noedit credential_search_placeholder = "Nhập vào từ khoá cần tìm" %}" value="{{ searchKeyword }}" />
                    <span class="input-group-btn">
                        <button class="btn btn-default"><i class="fa fa-search"></i></button>
                    </span>
                </div>
            </form>
        </div>
    </div>
    <form id="form_multi_update_tags" action="{{ MODULE_URL }}MultiUpdate" method="post">
    <div class="box-body table-responsive">
        <table class="table table-responsive table-hover table-striped">
            <thead>
                <tr>
                    <th style="width: 20px"><input id="chkAllCres" class="minimal" type="checkbox"></th>
                    <th>{% lang credential_name = 'Tên' %}</th>
                    <th style="max-width: 250px; word-wrap: break;">{% lang credential_username = 'Tài khoản' %}</th>
                    <th>{% lang credential_owner = 'Sở hữu' %}</th>
                    <th>{% lang credential_password = 'Mật khẩu' %}</th>
                    <th style="width: 180px">{% lang global_action = 'Tác vụ' %}</th>
                </tr>
            </thead>
            <tbody>
            {% for item in credentials %}
                <tr>
                    <td>
                        <input name="chkId[]" class="minimal chkCre" type="checkbox" value="{{ item.getId }}">
                    </td>
                    <td>
                        <b>{{ item.getName }}</a></b>
                        <p><a target="_blank" href="{{ item.getLocation }}">{{ item.getLocation }}</a></p>
                    </td>
                    <td>
                        <a aria-label="Copied" data-target="#username-{{ item.getId }}" id="username-{{ item.getId }}" class="btn-copy" href="#">{{ item.getUsername }}</a>
                        <p class="help-block"><a aria-label="Copied" data-target="#alternative-{{ item.getId }}" id="alternative-{{ item.getId }}" class="btn-copy">{{ item.getAlternative }}</a></p>
                    </td>
                    <td>{{ item.owner.getFirstName }}</td>
                    <td>
                        {% if not isSearch or item.isShared or item.isOwner(ADMIN) %}
                        <a aria-label="Copied" data-target="#password-{{ item.getId }}" title="{% lang credential_btn_password_title = 'Bấm vào để copy' %}" class="btn btn-default btn-copy"><i class="fa fa-key"></i></a>
                        <span style="display: none" id="password-{{ item.getId }}">{{ item.decodePassword }}</span>
                        {% endif %}
                    </td>
                    <td>
{% if not isSearch or item.isShared or item.isOwner(ADMIN) %}
<div id="information-{{ item.getId }}" style="display: none">
- Tên: {{ item.getName }}
- Địa chỉ: {{ item.getLocation }}
- Tài khoản: {{ item.getUsername }}
- Mật khẩu: {{ item.decodePassword }}
- Tài khoản phụ: {{ item.getAlternative }}
</div>
{% endif %}
                        <div class="btn-group">
                            {% if isSearch and not item.isShared and not item.isOwner(ADMIN) %}
                                <button title="Gửi yêu cầu chia sẻ" class="btn-request-share btn btn-default"><i class="fa fa-user-plus"></i></button>
                            {% else %}
                                <button aria-label="Copied!" data-target="#information-{{ item.getId }}" title="{% lang credential_btn_copy_title = 'Copy thông tin đăng nhập' %}" type="button" data-id="{{ item.getId }}" class="btn btn-default btn-copy"><i class="fa fa-copy"></i></button>
                                {% if not item.isShared or item.sharingMe.canEdit %}<button data-url="{{ MODULE_URL }}share/{{ item.getId }}" data-toggle="modal" data-target="#modal-ajax" data-title="{% lang credential_share_title = 'Chia sẻ thông tin đăng nhập' %}" title="{% lang credential_btn_share_title = 'Chia sẻ đến người dùng khác' %}" class="btn btn-default" type="button"><i class="fa fa-users"></i></button>
                                <a title="{% lang credential_btn_edit_title = 'Chỉnh sửa thông tin đăng nhập này' %}" class="btn btn-primary" href="{{ MODULE_URL }}edit/{{ item.getId }}"><i class="fa fa-edit"></i></a>
                                {% endif %}
                                {% if not item.isShared and item.isOwner(ADMIN)  %}
                                <a title="{% lang credential_btn_delete_title = 'Xoá thông tin đăng nhập này' %}" class="btn btn-danger" data-url="{{ MODULE_URL }}delete/{{ item.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="fa fa-close"></i></a>
                                {% endif %}
                            {% endif %}
                        </div>
                    </td>
                </tr>
            {% endfor %}
            </tbody>
        </table>
    </div><!-- .box-body -->
    <div class="box-footer">
        <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_btn_delete_title = "Xóa hết các mục đã chọn" %}"><i class="fa fa-remove"></i> {% lang global_btn_delete = "Xóa" %}</button>
        {% include 'partials/paging.tpl' %}
    </div>
    </form>
</div><!-- .box-info -->
