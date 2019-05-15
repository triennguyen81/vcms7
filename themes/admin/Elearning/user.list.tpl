{% for user in listUsers %}
<tr class="user-record">
    <td>
        <span class="user-no">{{ loop.index }}</span>
        <input type="hidden" name="ignore_user_ids[]" value="{{ user.getId }}" />
        {% if not class.getId %}
        <input type="hidden" name="users[{{ user.getId }}][id]" value="{{ user.getId }}" />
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
    <td>{{ user.getClassesEnrollCode }}</td>
    <td class="student-class-limit{{ user.isExpired?' expired' }}">
        <div class="input-group">
            <div class="input-group-addon"><i class="fa fa-hourglass-end" aria-hidden="true"></i></div>
            <input {% if class.getId %}data-id="{{ user.getClassesId }}"{% endif %} class="form-control date-picker edit-user-limit-time" type="text" name="users[{{ user.getId }}][limit_time]" value="{{ user.classLimitTime.format('d/m/Y') }}" placeholder="Ngày hết hạn" />
        </div>
    </td>
    <td><button data-id="{{ class.getId?user.getClassesId:0 }}" type="button" class="remove-user btn btn-danger"><i class="fa fa-trash"></i></button></td>
</tr>
{% endfor %}
{% if ajax %}
    {% include 'partials/date.picker.tpl' %}
{% endif %}
