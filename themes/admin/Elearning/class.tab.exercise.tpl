<div id="class-exercises" class="tab-pane">
    <div class="box box-success">
        <div class="box-header with-border">
            <i class="fa fa-edit text-light-blue"></i>
            <h3 class="box-title">{% lang class_exercises = 'Bài tập cho lớp học' %}</h3>
            <div class="pull-right">
                <button data-url="{{ MODULE_URL }}selectListexercise&containerExerciseId=exercises-list" data-toggle="modal" data-target="#modal-ajax" type="button" class="add-exercises btn btn-info">{% lang class_add_exercises = 'Thêm bài tập cho lớp học' %}</button>
            </div>
        </div><!-- .box-header -->
        <div class="box-body">
            <div class="row">
                <div class="col-md-12" id="exercises-list">
                   {% for key,item in class.exercises %}
                      <div class="col-md-3 exercises-item">
                            <input type="hidden" name="exercise_ids[]" value="{{ item.getId }}" />
                            <input type="hidden" name="ignore_exercise_ids[]" value="{{ item.getId }}" />
                            <div class="article-item-border">
                                <div class="row">
                                    <div class="col-md-5">
                                        <img src="{{ articleImgs[item.getId].getImageThumbUrl(200,150,2) }}" class="img-thumbnail img-responsive" />
                                    </div>
                                    <div class="col-md-7">
                                        <div class="row">
                                        <label class="article-item-title"><a href="{{ ROOT_URL }}vsadmin.php?vs=elearning/editexercises/{{ item.getId }}" target="_blank" title="{% lang noedit article_view_detail="Xem sản phẩm này ngoài public" %}">{{ item.getTitle }}</a></label>
                                        <div class="pull-right">
                                            <button data-id="{{ item.getId }}" data-type='class' type="button" class=" btn btn-xs btn-danger remove-exercises"><i class="fa fa-trash"></i></button>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row" style="margin-bottom: 10px">
                                <div class="col-md-12">
                                    <label>Ngày đóng: </label>
                                    <div class="input-group">
                                        <div class="input-group-addon remove-exercise"><i class="fa fa-calendar"></i></div>
                                        <input class="date-picker form-control" type="text" name="end_times_exercise[]" value="{{item.getEnd  | date('d/m/Y')}}" />                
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