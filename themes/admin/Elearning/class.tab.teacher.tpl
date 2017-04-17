 <div id="class-teacher" class="tab-pane">
     <div class="box box-danger">
        <div class="box-header with-border">
            <i class="fa fa-edit text-light-blue"></i>
            <h3 class="box-title">{% lang class_teachers = "Giảng viên lớp học" %}  <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></h3>
        </div>
        <div class="box-body">
            {% for teacher in teachers %}
            <div class="col-md-3">
                <input {% if class.hasTeacherId(teacher.getId) %} checked {% endif %}name="teacher_ids[]" type="checkbox" class="minimal" value="{{ teacher.getId }}" /> {{ teacher.getName }}
            </div>
            {% endfor %}
        </div>
    </div>
</div>