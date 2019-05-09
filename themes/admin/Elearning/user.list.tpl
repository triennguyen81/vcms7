{% for user in listUsers %}
<tr class="user-record">
    <td>
        <span class="user-no">{{ loop.index }}</span>
        <input type="hidden" name="ignore_user_ids[]" value="{{ user.getId }}" />
        {% if not class.getId %}
        <input type="hidden" name="user_ids[]" value="{{ user.getId }}" />
        {% endif %}
    </td>
    <td>
        {% if user.getAvatar %}
        <img src="{{ ROOT_URL }}uploads/avatar/{{user.getAvatar}}" style="height: 60px;" alt="" class="img-thumbnail img-responsive">
        {% endif %}
    </td>
    <td><a href="{{ ROOT_URL }}vsadmin.php?vs=user/edit/{{ user.getId }}" target="_blank" title="{% lang class_user_view_detail="Xem Chi tiết" %}"><strong>{{ user.getName }}</strong></td>
    <td>{{ user.getPhone }}</td>
    <td>{{ user.getEmail }}</td>
    <td>{{ enRolls[user.getId] }}</td>
    <td>
        {% if limits[user.getId]|date('U')|number_format > date()|date('U')|number_format %}
        <div class="input-group limit-{{user.getId}}">
            <div class="input-group-addon "><i class="fa fa-hourglass-start" aria-hidden="true"></i></div>
            <input data-user-id="{{ user.getId }}" class="form-control edit-user-limit-time" type="text" name="limit_time[{{ user.getId }}]" value="{{limits[user.getId] | date('d/m/Y')}}" placeholder="Ngày hết hạn" />
        </div>
        {% else %}
        <div class="input-group limit-{{user.getId}}" style="border:1px solid red">
            <div class="input-group-addon "><i class="fa fa-hourglass-end" aria-hidden="true" style="color: red"></i></div>
            <input data-user-id="{{ user.getId }}" class="form-control datepicker edit-user-limit-time" type="text" name="limit_time[{{ user.getId }}]" value="{{ limits[user.getId]| date('d/m/Y')}}" placeholder="Ngày hết hạn" />
        </div>
        {% endif %}
    </td>
    <td><button data-id="{{ class.getId?user.getId:0 }}" type="button" class="remove-user btn btn-danger"><i class="fa fa-trash"></i></button></td>
</tr>
{% endfor %}
{% if ajax %}
    {% include 'partials/date.picker.tpl' %}
{% endif %}
