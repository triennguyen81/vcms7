{# Render items when select users on pop up #}
{% for key,item in items %}
<div class="col-md-3 user-item">
    {% if not objectId %}<input type="hidden" name="user_ids[]" value="{{ item.getId }}" />{% endif %}
    <input type="hidden" name="ignore_user_ids[]" value="{{ item.getId }}" />
    <div class="user-item-border">
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                <label class="user-item-title">{{ item.getLastName }} {{ item.getFirstName }}</label>
                - Email: {{ item.getEmail }}<br />
                - Phone: {{ item.getPhone }}<br />
                - Sinh nhật: {{ item.getBirthday|date('d/m/Y') }}
                    <div class="pull-right">
                        <button data-id="{{ item.getId }}" type="button" class="remove-user btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{% endfor %}
