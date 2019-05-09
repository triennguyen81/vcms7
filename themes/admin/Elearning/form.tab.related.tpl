{% if SETTING.s(REQUEST.vs(0) ~ '_has_related_exercises',0) %}
{% include 'Article/list.articles.css.tpl' %}
<div id="article-related" class="tab-pane">
    <div class="row">
        <div class="col-md-12 form-group">
            <div class="pull-right">
                <button data-url="{{MODULE_URL}}selectListExercise&containerExerciseId=exercises-list" data-toggle="modal" data-target="#modal-ajax" type="button" class="add-articles btn btn-info">{% lang class_exercises = 'Bài tập cho lớp học' %}</button>
            </div>
        </div>
    </div>
    <div id="exercises-list" class="row connected-related">
        {% for key,item in lesson.exercises %}
            <div class="col-md-3 exercises-item">
                <input type="hidden" name="exercise_ids[]" value="{{ item.getId }}" />
                <div class="article-item-border">
                    <div class="row">
                        <div class="col-md-5">
                            <img src="{{ articleImgs[item.getId].getImageThumbUrl(200,150,2) }}" class="img-thumbnail img-responsive" />
                        </div>
                        <div class="col-md-7">
                            <div class="row">
                            <label class="article-item-title"><a href="{{ ROOT_URL }}vsadmin.php?vs=elearning/editexercises/{{ item.getId }}" target="_blank" title="{% lang noedit exercises_view_detail="Xem chi tiết bài tập" %}">{{ item.getTitle }}</a></label>
                            <div class="pull-right">
                                <button data-id="{{ item.getId }}" data-type='lesson' type="button" class=" btn btn-xs btn-danger remove-exercises"><i class="fa fa-trash"></i></button>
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
    <div class="row">
        <div class="col-md-12 form-group">
            <div class="pull-right">
                <button data-url="{{MODULE_URL}}selectListExercise&containerId=exercises-list" data-toggle="modal" data-target="#modal-ajax" type="button" class="add-articles btn btn-info">{% lang class_exercises = 'Bài tập cho lớp học' %}</button>
            </div>
        </div>
    </div>
</div>
{% endif %}
