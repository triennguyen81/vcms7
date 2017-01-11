{# Render items when select related articles on pop up #}
{% for key,item in items %}
<div class="col-md-4 article-item">
    {% if not objectId %}<input type="hidden" name="article_ids[]" value="{{ item.getId }}" />{% endif %}
    <input type="hidden" name="ignore_article_ids[]" value="{{ item.getId }}" />
    <div class="article-item-border">
        <div class="row">
            <div class="col-md-5">
                <img src="{{ articleImgs[item.getId].getImageThumbUrl(200,150,2) }}" class="img-thumbnail img-responsive" />
            </div>
            <div class="col-md-7">
                <div class="row">
                <label class="article-item-title"><a href="{{ ROOT_URL }}article/detail/{{ item.getId }}" target="_blank" title="{% lang noedit article_view_detail="Xem sản phẩm này ngoài public" %}">{{ item.getTitle }}</a></label>
                - {% lang article_price = "Giá" %}: {{ item.getPrice|number_format('2','.',',') }}<br />
                - {% lang article_quantity = "Số lượng" %}: {{ item.getQuantity }}<br />
                <div class="pull-right">
                    <button data-id="{{ item.getId }}" type="button" class="remove-article btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                </div>
                </div>
            </div>
        </div>
    </div>
</div>
{% endfor %}
