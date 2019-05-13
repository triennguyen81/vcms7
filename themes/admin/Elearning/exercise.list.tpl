{% for key,item in listExercises %}
<tr class="exercise-record">
    <td>
        <span class="exercise-no">{{ loop.index }}</span>
        <input type="hidden" name="exercise_ids[]" value="{{ item.getId }}" />
        <input type="hidden" name="ignore_exercise_ids[]" value="{{ item.getId }}" />
    </td>
    <td>
        <img src="{{ articleImgs[item.getId].getImageThumbUrl(200,150,2) }}" class="img-thumbnail img-responsive" />
    </td>
    <td>
        {{ item.getTitle }}
    </td>
    <td>
        <div class="input-group">
            <div class="input-group-addon remove-exercise"><i class="fa fa-calendar"></i></div>
            <input class="daterange-picker form-control" type="text" name="end_times_exercise[]" value="" />
        </div>
    </td>
    <td>
        <button data-id="{{ item.getId }}" data-type='class' type="button" class=" btn btn-xs btn-danger remove-exercises"><i class="fa fa-trash"></i></button>
    </td>
</tr>
{% endfor %}
{% if ajax %}
{% include 'partials/date.picker.tpl' %}
{% endif %}
