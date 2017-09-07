    <!-- USERS LIST -->
    <div class="box box-danger">
        <div class="box-header with-border">
            <h3 class="box-title">Danh sách quản trị viên</h3>

            <div class="box-tools pull-right">
                <span class="label label-danger">{{totalMember}} Members</span>
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                    </button>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body no-padding">
            <ul class="users-list clearfix">
                {% for item in members %}
                <li><div class="iconAvatar">
                {% if item.getAvatar is not empty %}
                    <img src="{{item.getAvatar}}" alt="User Image">
                {% else %}
                    <img src="{{ ADMIN_THEME_URL }}assets/img/avatar_default.png" alt="{{item.getFirstName}}">
                {% endif %}    
                    </div>
                    <a class="users-list-name" href="vsadmin.php?vs=admin/edit/{{item.getId}}">{{item.getFirstName}}</a>
                    <span class="users-list-date">{{item.getUpdatedAt}}</span>
                </li>
                {% endfor %}
            </ul>
            <!-- /.users-list -->
        </div>
        <!-- /.box-body -->
        <div class="box-footer text-center">
            <a href="vsadmin.php?vs=admin" class="uppercase">View All Users</a>
        </div>
        <!-- /.box-footer -->
    </div>