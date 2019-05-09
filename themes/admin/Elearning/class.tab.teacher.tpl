 <div id="class-teacher" class="tab-pane">
     <div class="row">
        {% for teacher in teachers %}
        <div class="col-md-3 col-lg-2">
            <input {% if class.hasTeacherId(teacher.getId) %} checked {% endif %}name="teacher_ids[]" type="checkbox" class="minimal" value="{{ teacher.getId }}" /> {{ teacher.getName }}
        </div>
        {% endfor %}
    </div>
</div>
