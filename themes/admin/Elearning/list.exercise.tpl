{# Render items when select related articles on pop up #}
<div class="picker-container">
{% for key,item in items %}
<div class="col-md-4 article-item">
    {% if not objectId %}<input type="hidden" name="exercise_ids[]" value="{{ item.getId }}" />{% endif %}
    <div class="article-item-border">
        <div class="row">
            <div class="col-md-5">
                <img src="{{ articleImgs[item.getId].getImageThumbUrl(200,150,2) }}" class="img-thumbnail img-responsive" />
            </div>
            <div class="col-md-7">
                <div class="row">
                <label class="article-item-title"><a href="{{ ROOT_URL }}article/detail/{{ item.getId }}" target="_blank" title="{% lang noedit article_view_detail="Xem sản phẩm này ngoài public" %}">{{ item.getTitle }}</a></label>
                <div class="pull-right">
                    <button data-id="{{ item.getId }}" type="button" class="remove-article btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row" style="margin-bottom: 10px">
        <div class="col-md-6">
            <label>Ngày mở: </label>
            <div class="input-group">
                <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                <input class="datepicker form-control" type="text" name="start_times[]" value="" />                
            </div>
        </div>        
    </div>
</div>
{% endfor %}
</div>

{% include 'partials/daterange.picker.tpl' %}