<div id="group-user" class="tab-pane">
	<div class="row">
		<div class="col-md-12">
			<div class="box box-success">
		        <div class="box-header with-border">
		            <i class="fa fa-edit text-light-blue"></i>
		            <h3 class="box-title">{% lang forum_group_add_user = 'Thành viên của nhóm ' %}</h3>
		            <div class="pull-right">
		                <button data-url="{{ MODULE_URL }}listUser&containerUserId=user-list" data-toggle="modal" data-target="#modal-ajax" type="button" class="add-users btn btn-info">{% lang forum_group_add_users = 'Thêm thành viên cho nhóm' %}</button>
		            </div>
		        </div><!-- .box-header -->
		        <div class="box-body">
		            <div class="row">
		                <div class="col-md-12" id="user-list">
		                   {% for key,item in users %}
		                        <div class="col-md-3 user-item">
		                            <input type="hidden" name="user_ids[]" value="{{ item.getId }}" />
		                            <input type="hidden" name="ignore_user_ids[]" value="{{ item.getId }}" />    
		                            <div class="article-item-border">
		                                <div class="row">
		                                    <div class="col-md-5">
		                                    {% if item.getAvatar %}
		                                        <img src="{{ ROOT_URL }}uploads/avatar/{{item.getAvatar}}" style="height: 120px;" alt="" class="img-thumbnail img-responsive">                    
		                                    {%endif  %}
		                                    </div>
		                                    <div class="col-md-7">
		                                        <div class="row">
		                                        <label class="article-item-title"><a href="{{ ROOT_URL }}vsadmin.php?vs=user/edit/{{ item.getId }}" target="_blank" title="{% lang class_user_view_detail="Xem Chi tiết" %}">{{ item.getEmail }}</a><br />
		                                        {{ item.getPhone }}<br />
		                                        {{ item.getFirstName }}<br />
		                                        {{ row.getBirthday|date('d/m/Y') }}
		                                        </label>
		                                        <div class="pull-right">
		                                            <button data-id="{{ item.getId }}" type="button" class="remove-user btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
		                                        </div>
		                                        </div>
		                                    </div>
		                                </div>
		                            </div>
		                        </div>  
		                        {% if loop.index%4==0 %} <div class="clearfix"></div> {% endif %}
		                   {% endfor %}
		                </div>
		            </div>
		        </div><!-- /.box-body -->
		    </div><!-- /.box -->
		</div>		
	</div>			
</div>