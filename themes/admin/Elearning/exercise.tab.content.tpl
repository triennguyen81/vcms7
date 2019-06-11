<div class="row">
    <div class="col-md-12 form-group">
        <div class="pull-right">
            <button data-url="{{MODULE_URL}}selectExercise&containerId=exercise-list" data-toggle="modal" data-target="#modal-ajax" type="button" class="add-exercise btn btn-info">{% lang elearning_btn_select_exercises = 'Thêm bài tập' %}</button>
        </div>
    </div>
</div>
<table class="table table-hover table-striped" style="max-width: 800px;">
    <thead>
        <tr>
            <th style="width: 50px;">STT</th>
            <th style="width: 100px;">Hình ảnh</th>
            <th>Tên bài tập</th>
            <th style="width: 240px;">Hạn nộp bài</th>
            <th style="width: 80px;">Tác vụ</th>
        </tr>
    </head>
    <tbody id="exercise-list">
        {% set listExercises = class.exercises %}
        {% include 'Elearning/exercise.list.tpl' %}
    </tbody>
</table>
