<div class="picker-container">
{% for key,item in items %}
<div class="col-md-3 exercises-item">
    <input type="hidden" name="exercise_ids[]" value="{{ item.getId }}" />
    <div class="article-item-border">
        <div class="row">
            <div class="col-md-5">
                <img src="{{ articleImgs[item.getId].getImageThumbUrl(200,150,2) }}" class="img-thumbnail img-responsive" />
            </div>
            <div class="col-md-7">
                <div class="row">
                <label class="article-item-title"><a href="{{ ROOT_URL }}vsadmin.php?vs=elearning/editexercises/{{ item.getId }}" target="_blank" title="{% lang noedit article_view_detail="Xem sản phẩm này ngoài public" %}">{{ item.getTitle }}</a></label>
                <div class="pull-right">
                    <button data-id="{{ item.getId }}" data-type='class' type="button" class=" btn btn-xs btn-danger remove-exercises"><i class="fa fa-trash"></i></button>
                </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row" style="margin-bottom: 10px">
        <div class="col-md-12">
            <label>Ngày đóng: </label>
            <div class="input-group">
                <div class="input-group-addon remove-exercise"><i class="fa fa-calendar"></i></div>
                <input class="datepicker form-control" type="text" name="end_times_exercise[]" value="" />                
            </div>
        </div>        
    </div>
</div>
{% endfor %}
</div>

{% include 'partials/daterange.picker.tpl' %}