<div id="class-lession" class="tab-pane">
    <div class="row">
        <div class="col-md-12">

        </div>
    </div>
    <div class="pull-right">
        <button data-url="{{ MODULE_URL }}selectLesson&containerId=lesson-list" data-toggle="modal" data-target="#modal-ajax" type="button" class="add-lessons btn btn-info">{% lang class_add_lessons = 'Thêm bài giảng cho lớp học' %}</button>
    </div>
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>STT</th>
                <th>Hình</th>
                <th>Tên bài giảng</th>
                <th>Ngày mở</th>
                <th>Ngày đóng</th>
                <th>Tác vụ</th>
            </tr>
        </thead>
        <tbody id="lesson-list">
            {% set listLessons = class.lessons %}
            {% include 'Elearning/lesson.list.tpl' %}
        </tbody>
    </table>
</div>
