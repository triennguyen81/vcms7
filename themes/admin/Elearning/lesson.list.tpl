{# Render items when select related articles on pop up #}
{% for classLesson in listLessons %}
    {% if class.getId %}{% set lesson = classLesson.lesson %}
    {% else %}{% set lesson = classLesson %}{% endif %}
<tr class="picker-container">
    <td>
        {{ loop.index }}
        <input type="hidden" name="ignore_lesson_ids[]" value="{{ lesson.getId }}" />
        {% if not class.getId %}
        <input type="hidden" name="lesson_ids[]" value="{{ lesson.getId }}" />
        {% endif %}
    </td>
    <td><img src="{{ FILE.getFeatured(lesson).getThumbURL(200,150,2) }}" class="img-thumbnail img-responsive" /> </td>
    <td>{{ lesson.getTitle }}</td>
    <td>
        <div class="input-group">
            <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
            <input class="daterange-picker form-control" type="text" name="start_times[{{ lesson.getId }}]" value="{{ lesson.getStart.format('d/m/Y') }}" />
        </div>
    </td>
    <td>
        <div class="input-group">
            <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
            <input class="daterange-picker form-control" type="text" name="end_times[{{ lesson.getId }}]" value="{{ lesson.getEnd.format('d/m/Y') }}" />
        </div>
    </td>
    <td><button data-id="{{ lesson.getId }}" type="button" class="btn btn-danger remove-lesson"><i class="fa fa-trash"></i></button></td>
</tr>
{% endfor %}
{% if ajax %}
    {% include 'partials/daterange.picker.tpl' %}
{% endif %}
