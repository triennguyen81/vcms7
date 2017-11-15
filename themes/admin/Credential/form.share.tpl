<table class="table table-responsive table-hover table-striped">
    <thead>
        <tr>
            <th style="width: 30px;">{% lang credential_share_no = 'STT' %}</th>
            <th>{% lang credential_share_user = 'Người dùng' %}</th>
            <th>{% lang credential_share_permission = 'Quyền' %}</th>
            <th style="width: 50px;">&nbsp;</th>
        </tr>
    </thead>
    <tbody>
        {% set shareRowCount = shares|length %}
        {% for share in shares %}
        <tr>
            <td class="form-share-no">{{ loop.index }}</td>
            <td>
                <select data-permission-target="#permission-{{ loop.index }}" data-user-id="{{ share.user.getId }}" data-current-user-id="{{ share.user.getId }}" data-id="{{ share.getId }}" style="width: 100%;" class="form-share-select-user share-user-autosave">
                    <option value="{{ share.user.getId }}" selected>{{ share.user.getFirstName }} {{ share.user.getLastName }}</option>
                </select>
            </td>
            <td>
                <select id="permission-{{ loop.index }}" data-id="{{ share.getId }}" data-user-id="{{ share.user.getId }}" style="width: 100%;" class="share-permission-autosave share-select-permission vs-select form-control">
                    <option value="0"{{ share.getPermission==0?' selected'}}>Không</option>
                    <option value="1"{{ share.getPermission==1?' selected'}}>Chỉ xem</option>
                    <option value="2"{{ share.getPermission==2?' selected'}}>Chỉnh sửa</option>
                </select>
            </td>
            <td><button data-id="{{ share.getId }}" title="{% lang noedit credential_share_btn_delete_title = 'Xoá chia sẻ này' %}" type="button" class="pos-role-btn-delete btn btn-danger"><i class="fa fa-close"></i></button></td>
        </tr>
        {% endfor %}
        <tr>
            <td class="form-share-no">{{ shareRowCount+1 }}</td>
            <td>
                <select data-placeholder="{% lang credential_share_choose_user = 'Nhập tên người dùng' %}" name="shares[user_id][]" style="width: 100%;" class="form-share-select-user">
                    <option></option>
                </select>
            </td>
            <td>
                <select name="shares[permission][]" style="width: 100%;" class="share-select-permission vs-select form-control">
                    <option value="0">Không</option>
                    <option value="1">Chỉ xem</option>
                    <option value="2">Chỉnh sửa</option>
                </select>
            </td>
            <td><button title="{% lang noedit credential_share_btn_add_title = 'Thêm người dùng để chia sẻ' %}" type="button" class="form-share-btn-add btn btn-info"><i class="fa fa-plus"></i></button></td>
        </tr>
    </tbody>
</table>
