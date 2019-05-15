{# Render items when select related articles on pop up #}
{% for classLesson in listLessons %}
    {% if class.getId %}{% set lesson = classLesson.lesson %}
    {% else %}{% set lesson = classLesson %}{% endif %}
<tr class="lesson-record picker-container">
    <td>
        {{ loop.index }}
        <input type="hidden" name="ignore_lesson_ids[]" value="{{ lesson.getId }}" />
        {% if not class.getId %}
        <input type="hidden" name="lessons[{{ lesson.getId }}][id]" value="{{ lesson.getId }}" />
        {% endif %}
    </td>
    <td><img src="{{ FILE.getFeatured(lesson).getThumbURL(80,60,2) }}" class="img-thumbnail img-responsive" /> </td>
    <td>{{ lesson.getTitle }}</td>
    <td>
        <div class="input-group">
            <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
            <input {% if class.getId %}data-id="{{ classLesson.getId }}" data-type="start" {% endif %}class="{{ class.getId?'lesson-autosave ' }}daterange-picker form-control" type="text" name="lessons[{{ lesson.getId }}][start_time]" value="{{ classLesson.startTime.format('d/m/Y') }}" />
        </div>
    </td>
    <td>
        <div class="input-group">
            <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
            <input {% if class.getId %}data-id="{{ classLesson.getId }}" data-type="end" {% endif %}class="{{ class.getId?'lesson-autosave ' }}daterange-picker form-control" type="text" name="lessons[{{ lesson.getId }}][end_time]" value="{{ classLesson.endTime.format('d/m/Y') }}" />
        </div>
    </td>
    <td><button {% if class.getId %}data-id="{{ classLesson.getId }}" {% endif %}type="button" class="btn btn-danger remove-lesson"><i class="fa fa-trash"></i></button></td>
</tr>
{% endfor %}
{% if ajax %}
    {% include 'partials/daterange.picker.tpl' %}
{% endif %}
