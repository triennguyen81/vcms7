{# Render items when select related products on pop up #}
{% for key, item in items %}
<div class="col-lg-4 col-md-6 col-xs-6 product-item">
    {% if not objectId %}<input type="hidden" name="product_ids[]" value="{{ item.getId }}" />{% endif %}
    <input type="hidden" name="i_ids[]" value="{{ item.getId }}" />
    <div class="item-border">
        <img src="{{ FILE.getFeatured(item).getThumbURL(200,150,2) }}" class="img-thumbnail img-responsive" />
        <div class="info">
            <label class="title"><a href="{{ ROOT_URL }}product/detail/{{ item.getId }}" target="_blank" title="{% lang noedit product_view_detail="Xem sản phẩm này ngoài public" %}">{{ item.getTitle }}</a></label>
            - {% lang product_price = 'Giá' %}: {{ item.getPrice|number_format('2','.',',') }}<br />
            - {% lang product_quantity = 'Số lượng' %}: {{ item.getQuantity }}<br />
        </div>
        <button data-object-id="{{ objectId }}" data-id="{{ item.getId }}" type="button" class="remove-product btn btn-xs btn-default"><i class="fa fa-trash"></i></button>
        <div class="clearfix"></div>
    </div><!-- .product-item-border -->
</div>
{% endfor %}
