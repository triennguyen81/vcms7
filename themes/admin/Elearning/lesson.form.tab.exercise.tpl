{% if SETTING.s(REQUEST.vs(0) ~ '_has_related_exercises',0) %}
<div id="exercises" class="tab-pane">
    <div class="row">
        <div class="col-md-12 form-group">
            <div class="pull-right">
                <button data-url="{{MODULE_URL}}selectExercise&containerId=exercises-list" data-toggle="modal" data-target="#modal-ajax" type="button" class="add-articles btn btn-info">{% lang elearning_btn_select_exercises = 'Thêm bài tập' %}</button>
            </div>
        </div>
    </div>
    <table class="table table-hover table-striped">
        <thead>
            <tr>
                <th>STT</th>
                <th>Hình ảnh</th>
                <th>Tên bài tập</th>
                <th>Hạn nộp bài</th>
                <th>Tác vụ</th>
            </tr>
        </head>
        <tbody id="exercise-list">
            {% set listExercises = lesson.exercises %}
            {% include 'Elearning/exercise.list.tpl' %}
        </tbody>
    </table>
</div>
{% endif %}
