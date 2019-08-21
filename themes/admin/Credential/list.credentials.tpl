<div class="table-responsive">
    <table class="table table-responsive table-hover table-striped">
        <thead>
            <tr>
                
                <th>{% lang credential_name = 'Tên' %}</th>
                <th>{% lang credential_username = 'Tài khoản' %}</th>
                <th>{% lang credential_owner = 'Sở hữu' %}</th>
                <th>{% lang credential_password = 'Mật khẩu' %}</th>
                <th style="width: 180px">{% lang global_action = 'Tác vụ' %}</th>
            </tr>
        </thead>
        <tbody>
        {% for item in credentials %}
            <tr>
                
                <td style="max-width: 250px; word-wrap: break-word;">
                    <b>{{ item.getName }}</a></b>
                    <p><a target="_blank" href="{{ item.getLocation }}">{{ item.getLocation }}</a></p>
                </td>
                <td>
                    <a aria-label="Copied" data-target="#username-{{ item.getId }}" id="username-{{ item.getId }}" class="btn-copy" href="#">{{ item.getUsername }}</a>
                    <p class="help-block"><a aria-label="Copied" data-target="#alternative-{{ item.getId }}" id="alternative-{{ item.getId }}" class="btn-copy">{{ item.getAlternative }}</a></p>
                </td>
                <td>{{ item.owner.getFirstName }}</td>
                <td>
                    {% if item.isSharedToMe or item.isOwner(ADMIN) %}
                    <a aria-label="Copied" data-target="#password-{{ item.getId }}" title="{% lang credential_btn_password_title = 'Bấm vào để copy' %}" class="btn btn-default btn-copy"><i class="fa fa-key"></i></a>
                    <textarea style="display: none" id="password-{{ item.getId }}">{{ item.decodePassword|raw }}</textarea>
                    {% endif %}
                </td>
                <td>
    {% if item.isSharedToMe or item.isOwner(ADMIN) %}
    <textarea id="information-{{ item.getId }}" style="display: none">
    - Tên: {{ item.getName }}
    - Địa chỉ: {{ item.getLocation }}
    - Tài khoản: {{ item.getUsername }}
    - Mật khẩu: {{ item.decodePassword|raw }}
    - Tài khoản phụ: {{ item.getAlternative }}
    </textarea>
    {% endif %}

    <div class="btn-group">
    {% if ADMIN.isRoot and item.owner.getStatus == 0 %}
            
            <a class="btn btn-default" href ="{{ MODULE_URL }}changeOwner/{{ item.getId  }}" title = "{% lang credetial_btn_update_title = 'Thay đổi sở hữu thông tin đăng nhập này' %}"><i class="fa fa-user-times"></i></a>
            <a title="{% lang credential_btn_delete_title = 'Xoá thông tin đăng nhập này' %}" class="btn btn-danger" data-url="{{ MODULE_URL }}delete/{{ item.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="fa fa-close"></i></a>
        {% else %}
    {% if not item.isSharedToMe and not item.isOwner(ADMIN) %}
        {% if item.isRequested %}
        <button type="button" title="{% lang credential_btn_requested_title = 'Yêu cầu chia sẻ đã được gửi' %}" class="btn btn-default"><i class="fa fa-check"></i></button>
               
        {% else %}
        <button data-id="{{ item.getId }}" type="button" title="{% lang credetial_btn_request_title = 'Gửi yêu cầu chia sẻ' %}" class="btn-share-request btn btn-default"><i class="fa fa-user-plus"></i></button>
        {% if ADMIN.isRoot and item.owner.getStatus == 0 %}
            <a title="{% lang credential_btn_delete_title = 'Xoá thông tin đăng nhập này' %}" class="btn btn-danger" data-url="{{ MODULE_URL }}delete/{{ item.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="fa fa-close"></i></a>
            <button data-id="{{ item.getId }}" type="button" title="{% lang credetial_btn_request_title = 'Gửi yêu cầu chia sẻ' %}" class="btn-share-request btn btn-default"><i class="fa fa-user-times"></i></button>
        {% endif %}
        {% endif %}
    {% else %}
        <button aria-label="Copied!" data-target="#information-{{ item.getId }}" title="{% lang credential_btn_copy_title = 'Copy thông tin đăng nhập' %}" type="button" data-id="{{ item.getId }}" class="btn btn-default btn-copy"><i class="fa fa-copy"></i></button>
        {% if not item.isSharedToMe or item.sharingMe.canEdit %}<button data-url="{{ MODULE_URL }}share/{{ item.getId }}" data-toggle="modal" data-target="#modal-ajax" data-title="{% lang credential_share_title = 'Chia sẻ thông tin đăng nhập' %}" title="{% lang credential_btn_share_title = 'Chia sẻ đến người dùng khác' %}" class="btn btn-default" type="button"><i class="fa fa-users"></i></button>
        <a title="{% lang credential_btn_edit_title = 'Chỉnh sửa thông tin đăng nhập này' %}" class="btn btn-primary" href="{{ MODULE_URL }}edit/{{ item.getId }}"><i class="fa fa-edit"></i></a>
        {% endif %}
        {% if not item.isSharedToMe and item.isOwner(ADMIN)  %}
        <a title="{% lang credential_btn_delete_title = 'Xoá thông tin đăng nhập này' %}" class="btn btn-danger" data-url="{{ MODULE_URL }}delete/{{ item.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="fa fa-close"></i></a>
        {% endif %}
    {% endif %}
    {% endif %}
    </div>
    </td>
    </tr>
        {% endfor %}
        </tbody>
    </table>
{% include 'partials/paging.tpl' %}
</div>
