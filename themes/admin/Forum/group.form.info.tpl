 <div id="group-info" class="tab-pane active">
     <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="title">{% lang forum_group_title = 'Tên nhóm' %} <small class="label bg-red">{% lang article_required = 'Bắt buộc' %}</small></label>
                <input type="text" class="form-control inputSlug" id="title" name="title" placeholder="{% lang noedit forum_group_title_placeholder = 'Nhập vào tiêu đề bài viết' %}" value="{{ data.getTitle }}">
            </div>
                               
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="intro">{% lang article_intro = 'Giới thiệu ngắn' %}</label>
                <textarea rows="3" class="form-control" id="intro" name="intro" placeholder="">{{ data.getIntro }}</textarea>
                <p class="help-block">{% lang forum_intro_help = 'Mô tả ngắn về nhóm diễn đàn' %}.</p>
            </div>
        </div>
        <div class="clearfix"></div>
        <div class="col-md-12">
           <div class="box box-success">
                <h3 class="box-title">{% lang forum_group_topics_permision = 'Quyền chủ đề' %}</h3>
                <div class="row">
                    <div class="col-md-4">
                        <h4>Thêm mới</h4>
                        <label><input type="radio" name="add_topic" value="0" {%if data.getAddTopic==0%}checked{% endif %}> Không được phép</label><br/>
                        <label><input type="radio" name="add_topic" value="1" {%if data.getAddTopic==1%}checked{% endif %}> Được phép</label>
                    </div>
                    <div class="col-md-4">
                        <h4>Xóa</h4>
                        <label><input type="radio" name="delete_topic" value="0" {%if data.getDeleteTopic==0%}checked{% endif %}> Không được phép</label><br/>
                        <label><input type="radio" name="delete_topic" value="1" {%if data.getDeleteTopic==1%}checked{% endif %}> Được phép xóa chủ đề sỡ hữu</label><br/>
                        <label><input type="radio" name="delete_topic" value="2" {%if data.getDeleteTopic==2%}checked{% endif %}> Được phép xóa tất cả chủ đề</label>
                    </div>
                    <div class="col-md-4">
                        <h4>Sửa</h4>
                        <label><input type="radio" name="edit_topic" value="0" {%if data.getEditTopic==0%}checked{% endif %}> Không được phép</label><br/>
                        <label><input type="radio" name="edit_topic" value="1" {%if data.getEditTopic==1%}checked{% endif %}> Được phép sửa chủ đề sỡ hữu</label><br/>
                        <label><input type="radio" name="edit_topic" value="2" {%if data.getEditTopic==2%}checked{% endif %}> Được phép sửa tất cả chủ đề</label>
                    </div>
                    <div class="clearfix"></div>
                    <div class="col-md-4">
                        <h4>Cố định</h4>
                        <label><input type="radio" name="sticky" value="0" {%if data.getAddTopic==0%}checked{% endif %}> Không được phép</label><br/>
                        <label><input type="radio" name="sticky" value="1" {%if data.getAddTopic==1%}checked{% endif %}> Được phép</label>
                    </div>
                    <div class="col-md-4">
                        <h4>Sắp xếp</h4>
                        <label><input type="radio" name="order" value="0" {%if data.getAddTopic==0%}checked{% endif %}> Không được phép</label><br/>
                        <label><input type="radio" name="order" value="1" {%if data.getAddTopic==1%}checked{% endif %}> Được phép</label>
                    </div>
                    <div class="col-md-4">
                        <h4>Đóng/mở</h4>
                        <label><input type="radio" name="status" value="0" {%if data.getAddTopic==0%}checked{% endif %}> Không được phép</label><br/>
                        <label><input type="radio" name="status" value="1" {%if data.getAddTopic==1%}checked{% endif %}> Được phép</label>
                    </div>
                </div>
           </div> 
        </div>
        <div class="col-md-12">
           <div class="box box-success">
                <h3 class="box-title">{% lang forum_group_comment_permision = 'Quyền comment' %}</h3>
                <div class="row">
                    <div class="col-md-4">
                        <h4>Thêm mới</h4>
                        <label><input type="radio" name="add_comment" value="0" {%if data.getAddComment==0%}checked{% endif %}> Không được phép</label><br/>
                        <label><input type="radio" name="add_comment" value="1" {%if data.getAddComment==1%}checked{% endif %}> Được phép</label>
                    </div>
                    <div class="col-md-4">
                        <h4>Xóa</h4>
                        <label><input type="radio" name="delete_comment" value="0" {%if data.getDeleteComment==0%}checked{% endif %}> Không được phép</label><br/>
                        <label><input type="radio" name="delete_comment" value="1" {%if data.getDeleteComment==1%}checked{% endif %}> Được phép xóa comment sỡ hữu</label><br/>
                        <label><input type="radio" name="delete_comment" value="2" {%if data.getDeleteComment==2%}checked{% endif %}> Được phép xóa tất cả comment</label>
                    </div>
                    <div class="col-md-4">
                        <h4>Sửa</h4>
                        <label><input type="radio" name="edit_comment" value="0" {%if data.getEditComment==0%}checked{% endif %}> Không được phép</label><br/>
                        <label><input type="radio" name="edit_comment" value="1" {%if data.getEditComment==1%}checked{% endif %}> Được phép sửa comment sỡ hữu</label><br/>
                        <label><input type="radio" name="edit_comment" value="2" {%if data.getEditComment==2%}checked{% endif %}> Được phép sửa tất cả comment</label>
                    </div>
                </div>
           </div> 
        </div>
    </div> 
</div>