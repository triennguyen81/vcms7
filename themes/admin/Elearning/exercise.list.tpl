{% for exerciseId, item in listExercises %}
<tr class="exercise-record">
    <td>
        <span class="exercise-no">{{ loop.index }}</span>
        {% if not exerciseObject.getId %}<input type="hidden" name="exercises[{{ exerciseId }}][id]" value="{{ exerciseId }}" />{% endif %}
        <input type="hidden" name="ignore_exercise_ids[]" value="{{ exerciseId }}" />
    </td>
    <td>
        <img src="{{ FILE.getFeatured('elearning_exercise', 'image', exerciseId).getThumbURL(80,60,2) }}" class="img-thumbnail img-responsive" />
    </td>
    <td>
        {{ item.getTitle }}
    </td>
    <td>
        <div class="input-group">
            <div class="input-group-addon remove-exercise"><i class="fa fa-calendar"></i></div>
            <input {% if exerciseObject.getId %}data-id="{{ item.getId }}"{% endif %} class="{% if exerciseObject.getId %}exercise-autosave {% endif %}date-picker form-control" type="text" name="exercises[{{ exerciseId }}][deadline]" value="{{ item.deadline.format('d/m/Y') }}" />
        </div>
    </td>
    <td>
        <button {% if exerciseObject.getId %}data-id="{{ item.getId }}"{% endif %} type="button" class="btn btn-xs btn-danger remove-exercise"><i class="fa fa-trash"></i></button>
    </td>
</tr>
{% endfor %}
{% if ajax %}
{% include 'partials/date.picker.tpl' %}
{% endif %}
