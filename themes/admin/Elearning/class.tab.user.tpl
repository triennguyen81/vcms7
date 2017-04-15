<div id="class-user" class="tab-pane">
    <div class="box box-success">
        <div class="box-header with-border">
            <i class="fa fa-edit text-light-blue"></i>
            <h3 class="box-title">{% lang class_user = "Học viên cho lớp học" %}</h3>
            <div class="pull-right">
                <button data-url="{{ MODULE_URL }}listUser&containerUserId=user-list" data-toggle="modal" data-target="#modal-ajax" type="button" class="add-users btn btn-info">{% lang class_add_user = "Thêm học viên cho lớp học" %}</button>
            </div>
        </div><!-- .box-header -->
        <div class="box-body">
            <div class="row">
                <div class="col-md-12" id="user-list">
                   {% for key,item in class.students %}
                        <div class="col-md-3 col-sm-6 user-item">
                            <input type="hidden" name="user_ids[]" value="{{ item.getId }}" />
                            <input type="hidden" name="ignore_user_ids[]" value="{{ item.getId }}" />    
                            <div class="article-item-border">
                                <div class="row">
                                    <div class="col-md-5">
                                    {% if item.getAvatar %}
                                        <img src="{{ BASE_URL }}uploads/avatar/{{item.getAvatar}}" style="height: 120px;" alt="" class="img-thumbnail img-responsive">                    
                                    {%endif  %}
                                    </div>
                                    <div class="col-md-7">
                                        <div class="row">
                                        <label class="article-item-title"><a href="{{ ROOT_URL }}vsadmin.php?vs=user/edit/{{ item.getId }}" target="_blank" title="{% lang class_user_view_detail="Xem Chi tiết" %}">{{ item.getEmail }}</a><br />
                                        {{ item.getPhone }}<br />
                                        {{ item.getFirstName }}<br />
                                        Mã enRolls: {{enRolls[item.getId]}}
                                        </label>
                                        <div class="pull-right">
                                            <button data-id="{{ item.getId }}" type="button" class="remove-user btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>    
                   {% endfor %}
                </div>
            </div>
        </div><!-- /.box-body -->
    </div><!-- /.box -->
</div>