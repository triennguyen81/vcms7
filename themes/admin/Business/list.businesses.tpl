{# Render items when select related businesss on pop up #}
{% for key,item in items %}
<div class="col-md-4 business-item">
    {% if not objectId %}<input type="hidden" name="business_ids[]" value="{{ item.getId }}" />{% endif %}
    <input type="hidden" name="ignore_business_ids[]" value="{{ item.getId }}" />
    <div class="business-item-border">
        <div class="row">
            <div class="col-md-5">
            {% if FILE.getFeatured(item) is defined %}
                <img src="{{ FILE.getFeatured(item).getThumbURL(150,100,2) }}" class="img-responsive" />
            {% endif %}
            </div>
            <div class="col-md-7">
                <div class="row">
                <label class="business-item-title">{{ item.getName }}</label>
                {{ item.getAddress }}
                <div class="pull-right">
                    <button data-id="{{ item.getId }}" type="button" class="remove-business btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                </div>
                </div>
            </div>
        </div>
    </div>
</div>
{% endfor %}
