{% if errorMessage is not empty %}
<div class="alert alert-danger alert-dismissible">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
    <h4><i class="icon fa fa-warning"></i> {% lang alert_default_title_error = 'Có lỗi xảy ra!' %}</h4>
    {{ errorMessage }}
</div>
{% endif %}
<form id="frm-credential-share" action="{{ MODULE_URL }}share" method="post">
    <input name="credential_id" type="hidden" value="{{ credential.getId }}"/>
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
                <td class="share-no">{{ loop.index }}</td>
                <td>
                    <select data-permission-target="#permission-{{ loop.index }}" data-user-id="{{ share.user.getId }}" data-current-user-id="{{ share.user.getId }}" data-id="{{ share.getId }}" style="width: 100%;" class="share-select-user share-user-autosave">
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
                <td class="share-no">{{ shareRowCount+1 }}</td>
                <td>
                    <select data-placeholder="{% lang credential_share_choose_user = 'Nhập tên người dùng' %}" name="shares[user_id][]" style="width: 100%;" class="share-select-user">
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
                <td><button title="{% lang noedit credential_share_btn_add_title = 'Thêm người dùng để chia sẻ' %}" type="button" class="share-btn-add btn btn-info"><i class="fa fa-plus"></i></button></td>
            </tr>
        </tbody>
        <tfoot>
            <tr><td colspan="4">{% include 'partials/ajax.messagebox.tpl' %}</td></tr>
            <tr>
                <td colspan="4" align="right"><button class="btn btn-primary" type="submit"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</td>
            </tr>
        </tfoot>
    </table>
</form>
{% include 'Credential/share.js.tpl' %}
