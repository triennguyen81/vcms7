{% for key,item in items %}
<div class="col-md-3 user-item">
    {% if not objectId %}<input type="hidden" name="user_ids[]" value="{{ item.getId }}" />{% endif %}
    <input type="hidden" name="ignore_user_ids[]" value="{{ item.getId }}" />    
    <div class="article-item-border">
        <div class="row">
            <div class="col-md-5">
            {% if item.getAvatar %}
                <img src="{{ ROOT_URL }}uploads/avatar/{{item.getAvatar}}" style="height: 120px;" alt="" class="img-thumbnail img-responsive">                    
            {%endif  %}
            </div>
            <div class="col-md-7">
                <div class="row">
                <label class="article-item-title"><a href="{{ ROOT_URL }}vsadmin.php?vs=user/edit/{{ item.getId }}" target="_blank" title="{% lang class_user_view_detail="Xem Chi tiết" %}">{{ item.getEmail }}</a><br />
                {{ item.getPhone }}<br />
                {{ item.getFirstName }}<br />
                {{ row.getBirthday|date('d/m/Y') }}
                </label>
                <div class="pull-right">
                    <button data-id="{{ item.getId }}" type="button" class="remove-user btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                </div>
                </div>
            </div>
        </div>
    </div>
</div>
{% endfor %}
