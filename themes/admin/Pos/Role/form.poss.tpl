{% if poss is empty %}
<div class="alert alert-danger alert-dismissible">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
    <h4><i class="icon fa fa-warning"></i> {% lang pos_empty_title = 'Chưa có cửa hàng nào được tạo!' %}</h4>
    {% lang pos_empty_message = 'Bạn cần phải tạo cửa hàng để sử dụng chức năng phân vai trò cho quản trị viên trong cửa hàng.' %}
</div>
{% else %}
{% include 'partials/ajax.messagebox.tpl' %}
<table class="table table-responsive table-hover table-striped" style="max-width: 1000px;">
    <thead>
        <tr>
            <th style="width: 30px" rowspan="2">{% lang global_number = 'STT' %}
            <th>{% lang pos_title = 'Tên cửa hàng' %}</th>
            <th style="width: 200px">{% lang pos_role = 'Vai trò' %}</th>
            <th style="width: 80px">{% lang pos_reset = 'Huỷ vai trò' %}</th>
        </tr>
    </thead>
    <tbody>
        {% for pos in poss %}
        <tr>
            <td>{{ loop.index }}</td>
            <td>{{ pos.getTitle }}</td>
            <td><select data-placeholder="{% lang pos_roles_choose_role = 'Chọn vai trò' %}" {{ (user.getId?' data-id="'~pos.getId~'"':' name="pos_roles['~pos.getId~']"')|raw }} style="width: 100%;" class="{{ user.getId?'pos-role-autosave ' }}vs-select form-control">
                <option></option>
                {% for group in groups %}
                <option value="{{ group.getId }}"{{ pos.userHasRole(user,group)?' selected':'' }}>{{ group.getTitle }}</option>
                {% endfor %}
            </select></td>
            <td><button data-id="{{ pos.getId }}" type="button" class="btn-reset-role btn btn-default"><i class="fa fa-reply"></i></button></td>
        </tr>
        {% endfor %}
    </tbody>
</table>
{% endif %}
