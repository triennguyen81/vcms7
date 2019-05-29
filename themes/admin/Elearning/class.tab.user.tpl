<div id="class-user" class="tab-pane">
    <div class="row">
        <div class="col-md-12">
            <div class="pull-right">
                <button data-url="{{ BASE_URL }}user/selectList&userContainerId=user-list&template=Elearning/user.list" data-toggle="modal" data-target="#modal-ajax" type="button" class="add-users btn btn-info">{% lang elearning_class_add_user = 'Thêm học viên' %}</button>
            </div>
        </div>
    </div>
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>STT</th>
                <th>Ảnh</th>
                <th>Họ tên</th>
                <th>Điện thoại</th>
                <th>Email</th>
                <th>Mã ghi danh</th>
                <th>Ngày hết hạn</th>
                <th>Tác vụ</th>
            </tr>
        </thead>
        <tbody id="user-list">
            {% set listUsers = class.students %}
            {% include 'Elearning/user.list.tpl' %}
        </tbody>
    </table>
</div>
