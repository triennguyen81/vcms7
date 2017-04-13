<div id="class-lession" class="tab-pane">
    <div class="box box-danger">
        <div class="box-header with-border">
            <i class="fa fa-edit text-light-blue"></i>
            <h3 class="box-title">{% lang class_lessons = "Bài giảng cho lớp học" %}  <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></h3>
            <div class="pull-right">
                <button data-url="{{ MODULE_URL }}selectList&containerId=lesson-list" data-toggle="modal" data-target="#modal-ajax" type="button" class="add-lessons btn btn-info">{% lang class_add_lessons = "Thêm bài giảng cho lớp học" %}</button>
            </div>
        </div><!-- .box-header -->
        <div class="box-body">
            <div class="row">
                <div class="col-md-12" id="lesson-list">
                   {% for key,item in class.lessons %}
                    <div class="col-md-4 article-item">  
                        <input type="hidden" name="lesson_ids[]" value="{{item.getId}}">                        
                        <input type="hidden" name="ignore_lesson_ids[]" value="{{item.getId}}">                        
                        <div class="article-item-border">
                            <div class="row">
                                <div class="col-md-5">
                                    <img src="{{ articleImgs[item.getId].getImageThumbUrl(200,150,2) }}" class="img-thumbnail img-responsive" />
                                </div>
                                <div class="col-md-7">
                                    <div class="row">
                                    <label class="article-item-title"><a href="{{ ROOT_URL }}article/detail/{{ item.getId }}" target="_blank" title="{% lang noedit article_view_detail="Xem sản phẩm này ngoài public" %}">{{ item.entity.getTitle }}</a></label>
                                    <div class="pull-right">
                                        <button data-id="{{ item.getId }}" type="button" class="remove-lesson btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                                    </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row" style="margin-bottom: 10px">
                            <div class="col-md-6">
                                <label>Ngày mở: </label>
                                <div class="input-group">
                                    <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                                    <input class="datepicker form-control" type="text" name="start_times[]" value="{{item.getStart  | date('d/m/Y')}}" />                
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label>Ngày đóng: </label>
                                <div class="input-group">
                                    <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                                    <input class="datepicker form-control" type="text" name="end_times[]" value="{{item.getEnd | date('d/m/Y')}}" />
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