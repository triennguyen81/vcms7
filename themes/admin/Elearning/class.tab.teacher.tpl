 <div id="class-teacher" class="tab-pane">
     <div class="row">
        {% for teacher in teachers %}
        <div class="col-md-3 col-lg-2">
            <input{% if class.getId %} data-id="{{ teacher.getId }}" data-class-id="{{ class.getId }}"{% endif %}{% if class.hasTeacher(teacher) %} checked{% endif %} name="teacher_ids[]" type="checkbox" class="minimal{% if class.getId %} teacher-autosave{% endif %}" value="{{ teacher.getId }}" /> {{ teacher.getName }}
        </div>
        {% endfor %}
    </div>
</div>
