{# Render items when select users on pop up #}
{% for key,item in items %}
<div class="col-md-3 user-item">
    <input type="hidden" name="user_ids[]" value="{{ item.getId }}" />
    <div class="user-item-border">
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                <label class="user-item-title">{{ item.getLastName }} {{ item.getFirstName }}</label>
                - Email: {{ item.getEmail }}<br />
                - Phone: {{ item.getPhone }}<br />
                - Sinh nhật: {{ item.getBirthday|date('d/m/Y') }}
                <div class="pull-right">
                    {% if product.getId %}
                    <button data-id="{{ item.getId }}" type="button" class="remove-user btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                    {% else %}
                    <button type="button" class="remove-user btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                    {% endif %}
                </div>
                </div>
            </div>
        </div>
    </div>
</div>
{% endfor %}
