<div class="table-responsive">
    <table class="table table-responsive table-hover table-striped">
        <thead>
            <tr>
                <th style="width: 20px"><input id="chkAllCres" class="minimal" type="checkbox"></th>
                <th>{% lang credential_name = 'Tên' %}</th>
                <th style="max-width: 250px; word-wrap: break;">{% lang credential_username = 'Tài khoản' %}</th>
                <th>{% lang credential_owner = 'Sở hữu' %}</th>
                <th>{% lang credential_share_requester = 'Người yêu cầu' %}</th>
                <th style="width: 100px">{% lang global_action = 'Tác vụ' %}</th>
            </tr>
        </thead>
        <tbody>
        {% for item in requests %}
            <tr>
                <td>
                    <input name="chkId[]" class="minimal chkCre" type="checkbox" value="{{ item.getId }}">
                </td>
                <td>
                    <b>{{ item.credential.getName }}</a></b>
                    <p><a target="_blank" href="{{ item.credential.getLocation }}">{{ item.credential.getLocation }}</a></p>
                </td>
                <td>
                    <a aria-label="Copied" data-target="#username-{{ item.credential.getId }}" id="username-{{ item.credential.getId }}" class="btn-copy" href="#">{{ item.credential.getUsername }}</a>
                    <p class="help-block"><a aria-label="Copied" data-target="#alternative-{{ item.credential.getId }}" id="alternative-{{ item.credential.getId }}" class="btn-copy">{{ item.credential.getAlternative }}</a></p>
                </td>
                <td>{{ item.credential.owner.getFirstName }}</td>
                <td>{{ item.requester.getFirstName }}</td>
                <td>
                    <div class="btn-group">
                        <button data-id="{{ item.getId }}" type="button" class="btn-accept-request btn btn-info" title="Cấp quyền truy cập"><i class="fa fa-check"></i></button>
                        <button data-id="{{ item.getId }}" type="button" class="btn-delete-request btn btn-danger" title="Xóa yêu cầu"><i class="fa fa-close"></i></button>
                    </div>
                </td>
            </tr>
        {% endfor %}
        </tbody>
    </table>
</div>
